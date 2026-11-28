@extends('layouts.main.master')
@section('title')
{{ getLanguage('uiFaq') }}
@endsection
@section('description')
{{ getLanguage('uiFaq') }}
@endsection
@section('schema')
    @php
        $questions = [];
        foreach ($homeFaqs ?? [] as $faq) {
            $question = seo_text($faq->question);
            $answer = seo_text($faq->answer, 500);
            if ($question === '' || $answer === '') {
                continue;
            }
            $questions[] = [
                '@type' => 'Question',
                'name' => $question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
            ];
        }
        $faqPage = [
            '@type' => 'FAQPage',
            '@id' => url()->current() . '#faq',
            'inLanguage' => seo_in_language(),
            'mainEntity' => $questions,
        ];
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('uiFaq'), 'url' => url()->current()],
            ]),
            seo_page('WebPage', getLanguage('uiFaq'), getLanguage('uiFaq')),
            $questions ? $faqPage : null,
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('image')
{{url('frontend/images/12.jpg')}}
@endsection
@section('css')
<link href="{{url('frontend/css/breadcrumb_style.scss.css')}}" rel="stylesheet" type="text/css" media="all" />
<link href="{{url('frontend/css/paginate.scss.css')}}" rel="stylesheet" type="text/css" media="all" />
<link href="{{url('frontend/css/style_page.scss.css')}}" rel="stylesheet" type="text/css" media="all" />
@endsection
@section('js')
@endsection
@section('content')
<div class="bodywrap">
   <section class="bread-crumb">
      <div class="container">
         <ul class="breadcrumb" >
            <li class="home">
               <a  href="/" ><span >Trang chủ</span></a>						
               <span class="mr_lr">
                  &nbsp;
                  <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-right" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="svg-inline--fa fa-chevron-right fa-w-10">
                     <path fill="currentColor" d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z" class=""></path>
                  </svg>
                  &nbsp;
               </span>
            </li>
            <li><strong ><span>Câu hỏi thường gặp</span></strong></li>
         </ul>
      </div>
   </section>
   <section class="page page-faq">
      <div class="container">
         <div class="page-title category-title d-none">
            <h1 class="title-head"><a href="#">Câu hỏi thường gặp</a></h1>
         </div>
         <div class="pg_page padding-top-15">
            <div class="row">
               <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 col-12 order-lg-2 order-md-2">
                  <div class="box_right_faq">
                     
                     <div class="form-contact box_hoi_dap">
                        <h2 class="box_muc_luc">
                           LIÊN HỆ VỚI CHÚNG TÔI
                        </h2>
                        <span class="content-form">
                        Nếu bạn có thắc mắc gì, có thể gửi yêu cầu cho chúng tôi, và chúng tôi sẽ liên lạc lại với bạn sớm nhất có thể .
                        </span>
                        <div id="pagelogin">
                           <form method="post" action="{{route('postcontact')}}" id="contact" accept-charset="UTF-8">
                              @csrf
                             <div class="group_contact">
                                 <input placeholder="Họ và tên" type="text" class="form-control  form-control-lg" required value="" name="name">
                                 <input placeholder="Email" type="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" required id="email1" class="form-control form-control-lg" value="" name="email">
                                 <input type="number" placeholder="Điện thoại*" name="phone"  class="form-control form-control-lg" required>
                                 <textarea placeholder="Nội dung" name="mess" id="comment" class="form-control content-area form-control-lg" rows="5" Required></textarea>
                                 <button type="submit" class="btn-lienhe">Gửi thông tin</button>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 col-12 order-lg-1 order-md-1">
                  <div class="content-page rte">
                     <div class="product-fpt-with-stick-tab" style="margin-top: 0px">
                        <div class="panel-group" id="accordion1" role="tablist" aria-multiselectable="true">
                           @forelse ($homeFaqs ?? [] as $index => $faq)
                           <div class="faq{{ $index === 0 ? ' active' : '' }}">
                              <h4>{{ $loop->iteration }}. {{ languageName($faq->question) }}</h4>
                              <div class="content" style="{{ $index === 0 ? 'display:block' : 'display:none' }}">
                                 {!! languageName($faq->answer) !!}
                              </div>
                           </div>
                           @empty
                           <p class="mb-0">{{ getLanguage('uiNoFaq') }}</p>
                           @endforelse
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <script>
      $('.faq h4').on('click', function(e){
         e.preventDefault();var $this = $(this);
         $this.parents('.faq').find('.content').slideToggle();
         $this.parents('.faq').toggleClass('active');
         return false;
      });
      $(document).on('click', '.title-muc-luc a[href^="#"]', function (event) {
         event.preventDefault();
         $('html, body').animate({
            scrollTop: $($.attr(this, 'href')).offset().top - 10
         }, 500);
      });
   </script>
   <div id="js-global-alert" class="alert alert-success" role="alert">
      <button type="button" class="close"><span aria-hidden="true"><span aria-hidden="true">&times;</span></span></button>
      <h5 class="alert-heading"></h5>
      <p class="alert-content"></p>
   </div>
</div>
@endsection