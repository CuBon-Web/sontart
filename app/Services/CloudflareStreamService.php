<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CloudflareStreamService
{
    protected $apiToken;
    protected $accountId;

    public function __construct()
    {
        $this->apiToken = env('CLOUDFLARE_STREAM_API_TOKEN') ?: env('CLOUDFLARE_IMAGES_API_TOKEN');
        $this->accountId = env('CLOUDFLARE_ACCOUNT_ID');
    }

    /**
     * Tạo link upload một lần. Trình duyệt gửi file thẳng lên Cloudflare, server không nhận video.
     */
    public function createDirectUpload($name = '', $maxDurationSeconds = 7200)
    {
        $this->assertConfigured();
        $maxDurationSeconds = max(60, min(21600, (int) $maxDurationSeconds));
        $response = Http::withHeaders($this->headers())
            ->post($this->endpoint('stream/direct_upload'), [
                'maxDurationSeconds' => $maxDurationSeconds,
                'meta' => ['name' => mb_substr(trim((string) $name), 0, 120)],
            ]);

        $json = $response->json();
        if (!$response->successful() || empty($json['success'])) {
            Log::warning('Cloudflare Stream direct upload failed', ['body' => $json]);
            throw new \RuntimeException($this->errorMessage($json, 'Không tạo được link upload video.'));
        }

        return [
            'uid' => $json['result']['uid'] ?? '',
            'uploadURL' => $json['result']['uploadURL'] ?? '',
        ];
    }

    public function video($uid)
    {
        $this->assertConfigured();
        $uid = trim((string) $uid);
        if ($uid === '') {
            throw new \RuntimeException('Thiếu mã video.');
        }

        $response = Http::withHeaders($this->headers())->get($this->endpoint('stream/' . $uid));
        $json = $response->json();
        if (!$response->successful() || empty($json['success'])) {
            throw new \RuntimeException($this->errorMessage($json, 'Không đọc được trạng thái video.'));
        }

        $result = $json['result'] ?? [];

        return [
            'uid' => $result['uid'] ?? $uid,
            'ready' => !empty($result['readyToStream']),
            'state' => $result['status']['state'] ?? '',
            'duration' => (int) round($result['duration'] ?? 0),
            'thumbnail' => $result['thumbnail'] ?? '',
            'preview' => $result['preview'] ?? '',
            'playback' => $result['playback']['hls'] ?? '',
            'iframe' => 'https://iframe.videodelivery.net/' . ($result['uid'] ?? $uid),
        ];
    }

    public function playbackToken($uid, $ttl = 14400)
    {
        $this->assertConfigured();
        $uid = trim((string) $uid);
        if ($uid === '') {
            throw new \RuntimeException('Thiếu mã video.');
        }
        $this->lockVideo($uid);
        $key = $this->signingKey();
        $header = $this->base64Url(json_encode(['alg' => 'RS256', 'kid' => $key['id']]));
        $body = $this->base64Url(json_encode([
            'sub' => $uid,
            'kid' => $key['id'],
            'exp' => time() + max(300, (int) $ttl),
        ]));
        $input = $header . '.' . $body;
        $private = openssl_pkey_get_private($key['pem']);
        if (!$private) {
            throw new \RuntimeException('Khóa ký video không hợp lệ.');
        }
        $signature = '';
        if (!openssl_sign($input, $signature, $private, OPENSSL_ALGO_SHA256)) {
            throw new \RuntimeException('Không ký được liên kết video.');
        }

        return $input . '.' . $this->base64Url($signature);
    }

    public function delete($uid)
    {
        $uid = trim((string) $uid);
        if ($uid === '' || empty($this->apiToken) || empty($this->accountId)) {
            return null;
        }

        $response = Http::withHeaders($this->headers())->delete($this->endpoint('stream/' . $uid));
        if (!$response->successful()) {
            Log::warning('Cloudflare Stream delete failed', ['uid' => $uid, 'body' => $response->json()]);
        }

        return $response->json();
    }

    protected function assertConfigured()
    {
        if (empty($this->apiToken) || empty($this->accountId)) {
            throw new \RuntimeException('Chưa cấu hình Cloudflare Stream.');
        }
    }

    protected function headers()
    {
        return ['Authorization' => 'Bearer ' . $this->apiToken];
    }

    protected function signingKey()
    {
        $path = storage_path('app/cloudflare-stream-signing.json');
        if (is_file($path)) {
            $saved = json_decode((string) file_get_contents($path), true);
            if (!empty($saved['id']) && !empty($saved['pem'])) {
                $saved['pem'] = $this->normalizePem($saved['pem']);
                return $saved;
            }
        }

        $response = Http::withHeaders($this->headers())->post($this->endpoint('stream/keys'));
        $json = $response->json();
        $id = $json['result']['id'] ?? '';
        $pem = $this->normalizePem($json['result']['pem'] ?? '');
        if (!$response->successful() || $id === '' || $pem === '') {
            Log::warning('Cloudflare Stream signing key failed', [
                'status' => $response->status(),
                'errors' => is_array($json) ? ($json['errors'] ?? []) : [],
            ]);
            throw new \RuntimeException('Không tạo được khóa ký video.');
        }
        file_put_contents($path, json_encode(['id' => $id, 'pem' => $pem]));

        return ['id' => $id, 'pem' => $pem];
    }

    protected function lockVideo($uid)
    {
        $path = storage_path('app/cloudflare-stream-locked.json');
        $locked = is_file($path) ? json_decode((string) file_get_contents($path), true) : [];
        if (!is_array($locked)) {
            $locked = [];
        }
        if (!empty($locked[$uid])) {
            return;
        }
        $response = Http::withHeaders($this->headers())->post($this->endpoint('stream/' . $uid), [
            'uid' => $uid,
            'requireSignedURLs' => true,
        ]);
        $json = $response->json();
        if ($response->successful() && !empty($json['success'])) {
            $locked[$uid] = true;
            file_put_contents($path, json_encode($locked));
            return;
        }
        Log::warning('Cloudflare Stream signed playback was not enabled', [
            'uid' => $uid,
            'status' => $response->status(),
            'errors' => is_array($json) ? ($json['errors'] ?? []) : [],
        ]);
    }

    protected function normalizePem($pem)
    {
        $pem = trim((string) $pem);
        if ($pem !== '' && strpos($pem, '-----BEGIN') !== 0) {
            $decoded = base64_decode($pem, true);
            if ($decoded && strpos($decoded, '-----BEGIN') === 0) {
                $pem = trim($decoded);
            }
        }

        return $pem;
    }

    protected function base64Url($value)
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    protected function endpoint($path)
    {
        return 'https://api.cloudflare.com/client/v4/accounts/' . $this->accountId . '/' . ltrim($path, '/');
    }

    protected function errorMessage($json, $fallback)
    {
        $errors = is_array($json) ? ($json['errors'] ?? []) : [];
        if (!empty($errors[0]['message'])) {
            $detail = $errors[0]['message'];
            if (!empty($errors[0]['messages']) && is_array($errors[0]['messages'])) {
                $detail .= ': ' . implode(' ', $errors[0]['messages']);
            }
            return $detail;
        }

        return $fallback;
    }
}
