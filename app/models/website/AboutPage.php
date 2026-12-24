<?php

namespace App\models\website;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $table = 'about_page';

    protected $fillable = [
        'mission_statement',
        'chip1_image',
        'chip2_image',
        'feature_bg_image',
        'goal_label',
        'goal_big',
        'goal_text',
        'vision_label',
        'vision_text_1',
        'vision_text_2',
        'purpose_label',
        'purpose_text_1',
        'purpose_text_2',
        'gallery_images',
        'founder_image',
        'founder_name',
        'founder_title',
        'founder_meta_1',
        'founder_meta_2',
        'founder_list',
        'piece_quote',
        'pieces',
        'team_title',
        'team_link',
        'team_members',
    ];

    public function getGalleryImagesArrayAttribute(): array
    {
        $data = json_decode($this->gallery_images ?: '[]', true);
        return is_array($data) ? array_values(array_filter($data)) : [];
    }

    public function getFounderListArrayAttribute(): array
    {
        $data = json_decode($this->founder_list ?: '[]', true);
        if (!is_array($data)) {
            return [];
        }
        return array_values($data);
    }

    public function getPiecesArrayAttribute(): array
    {
        $data = json_decode($this->pieces ?: '[]', true);
        return is_array($data) ? array_values($data) : [];
    }

    public function getTeamMembersArrayAttribute(): array
    {
        $data = json_decode($this->team_members ?: '[]', true);
        return is_array($data) ? array_values($data) : [];
    }
}
