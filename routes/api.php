<?php

use Illuminate\Http\Request;

use Spatie\Analytics\Period;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('store_file','Api\AllController@fileStore');
Route::group(['namespace'=>'Api','middleware' => 'api'],function(){
	Route::post('login','AuthController@login');
	Route::post('upload-image','AllController@uploadImage');
	Route::post('upload-image-multi','AllController@uploadImageMulti');
	
});
Route::group(['namespace'=>'Api','middleware'=>'auth:api'],function(){

	Route::get('/rolee', function () {
		$user = request()->user();
		dd($user->can('view-users'));
		return view('welcome');
	})->middleware('auth');

	Route::post('logout','AuthController@logout'); 
	Route::get('getNotification','NotificationController@get');
	Route::get('profile','AuthController@authentication');
	Route::post('profile/update','AuthController@updateProfile');
	Route::post('profile/change-password','AuthController@changePassword');
	Route::group(['prefix' => 'admin-user'], function(){
		Route::get('list','AdminUserController@list')->middleware('rbac.permission:rbac.view');
		Route::post('create','AdminUserController@create')->middleware('rbac.permission:rbac.create');
		Route::post('update-role/{id}','AdminUserController@updateRole')->middleware('rbac.permission:rbac.update');
		Route::post('reset-password/{id}','AdminUserController@resetPassword')->middleware('rbac.permission:rbac.update');
	});
	Route::group(['prefix' => 'rbac'], function(){
		Route::get('permissions', 'RbacController@permissions')->middleware('rbac.permission:rbac.view');
		Route::post('permission/create', 'RbacController@createPermission')->middleware('rbac.permission:rbac.create');
		Route::get('roles', 'RbacController@roles')->middleware('rbac.permission:rbac.view');
		Route::post('role/create', 'RbacController@createRole')->middleware('rbac.permission:rbac.create');
		Route::post('role/update-permissions/{id}', 'RbacController@updateRolePermissions')->middleware('rbac.permission:rbac.update');
		Route::get('admin-users', 'RbacController@adminUsers')->middleware('rbac.permission:rbac.view');
		Route::post('admin-users/assign-roles/{id}', 'RbacController@assignRolesToUser')->middleware('rbac.permission:rbac.update');
	});
	Route::group(['prefix'=>'menu'],function(){
		Route::get('listMenu','MenuController@listMenu')->middleware('rbac.permission:menu.view');
		Route::get('getAllMenu','MenuController@getAllMenu')->middleware('rbac.permission:menu.view');
		Route::post('saveChangeMenu','MenuController@saveChangemenu')->middleware('rbac.permission:menu.update');
		Route::post('addNewMenu','MenuController@addNewMenu')->middleware('rbac.permission:menu.create');
		Route::get('getEditMenu/{id}','MenuController@getEditMenu')->middleware('rbac.permission:menu.view');
		Route::post('saveEditMenuById/{id}','MenuController@saveEditMenuById')->middleware('rbac.permission:menu.update');
		Route::get('deleteMenuById/{id}','MenuController@deleteMenuById')->middleware('rbac.permission:menu.delete');
	});
	Route::group(['prefix' => 'language'], function () {
		Route::post('detailLanguage', 'LanguageController@detailLanguage')->middleware('rbac.permission:language.view')->name('language.detail');
		Route::post('saveLanguage', 'LanguageController@saveLanguage')->middleware('rbac.permission:language.update')->name('language.save');
		Route::post('searchLanguage', 'LanguageController@searchLanguage')->middleware('rbac.permission:language.view')->name('language.search');
		Route::post('activeLanguage', 'LanguageController@getActiveLanguage')->middleware('rbac.permission:language.view')->name('language.active');
		Route::post('saveLanguageStatic', 'LanguageController@saveLanguageStatic')->middleware('rbac.permission:language.update')->name('language.saveLanguageStatic');
		Route::post('searchLanguageStatic', 'LanguageController@searchLanguageStatic')->middleware('rbac.permission:language.view')->name('language.searchLanguageStatic');
		Route::post('saveLanguageStaticByLang', 'LanguageController@saveLanguageStaticByLang')->middleware('rbac.permission:language.update')->name('language.saveLanguageStaticByLang');
		Route::get('deleteLanguage/{code}', 'LanguageController@deleteLanguage')->middleware('rbac.permission:language.delete')->name('language.delete');
		Route::get('deleteLanguageStatic/{key}', 'LanguageController@deleteLanguageStatic')->middleware('rbac.permission:language.delete')->name('language.deleteLanguageStatic');
	}); 
	Route::group(['prefix'=>'bill','namespace'=>'Bill'], function(){
		Route::get('list','BillController@list')->middleware('rbac.permission:bill.view');
		Route::post('add','BillController@add')->middleware('rbac.permission:bill.create');
		Route::post('draft','BillController@draft')->middleware('rbac.permission:bill.update');
		Route::get('detail/{code}','BillController@detail')->middleware('rbac.permission:bill.view');
		Route::post('change-status','BillController@changeStatus')->middleware('rbac.permission:bill.update');
	});
	Route::group(['prefix'=>'pagecontent'], function(){
		Route::post('add','PageContentController@add')->middleware('rbac.permission:pagecontent.create');
	});
	Route::group(['prefix'=>'messcontact'], function(){
		Route::post('list','AllController@listMesscontact')->middleware('rbac.permission:message.view');
	});
	Route::post('addLibrary','AllController@addLibrary')->middleware('rbac.permission:library.create');
	Route::group(['prefix'=>'product', 'namespace'=>'Product'], function(){
		Route::post('create','ProductController@create')->middleware('rbac.permission:product.create');
		Route::post('list','ProductController@list')->middleware('rbac.permission:product.view');
		Route::post('bulk-delete','ProductController@bulkDelete')->middleware('rbac.permission:product.delete');
		Route::post('bulk-status','ProductController@bulkStatus')->middleware('rbac.permission:product.update');
		Route::post('toggle-field','ProductController@toggleField')->middleware('rbac.permission:product.update');
		Route::post('bulk-duplicate','ProductController@bulkDuplicate')->middleware('rbac.permission:product.create');
		Route::get('edit/{id}','ProductController@edit')->middleware('rbac.permission:product.view');
		Route::get('delete/{id}','ProductController@delete')->middleware('rbac.permission:product.delete');
		Route::get('duplicate/{id}','ProductController@duplicate')->middleware('rbac.permission:product.create');
		Route::get('listtags/{id}','ProductController@listTags')->middleware('rbac.permission:product.view');
		Route::get('artists','ProductController@artists')->middleware('rbac.permission:product.view');
		Route::get('list_variant_sku/{id}','ProductController@listVariantSku')->middleware('rbac.permission:product.view');
		Route::group(['prefix'=>'category'], function(){
			Route::post('add','CategoryController@add')->middleware('rbac.permission:product.create');
			Route::post('list','CategoryController@list')->middleware('rbac.permission:product.view');
			Route::post('sort','CategoryController@sort')->middleware('rbac.permission:product.update');
			Route::get('delete/{id}','CategoryController@delete')->middleware('rbac.permission:product.delete');
			Route::get('edit/{id}','CategoryController@edit')->middleware('rbac.permission:product.view');
		});
		Route::group(['prefix'=>'product_type'], function(){
			Route::post('add','TypeProductController@add')->middleware('rbac.permission:product.create');
			Route::post('list','TypeProductController@list')->middleware('rbac.permission:product.view');
			Route::get('delete/{id}','TypeProductController@delete')->middleware('rbac.permission:product.delete');
			Route::get('edit/{id}','TypeProductController@edit')->middleware('rbac.permission:product.view');
			Route::get('findCateType/{cate_id}','TypeProductController@findType')->middleware('rbac.permission:product.view');
		});
		Route::group(['prefix'=>'type_two'], function(){
			Route::post('add','TypeTwoProductController@add')->middleware('rbac.permission:product.create');
			Route::post('list','TypeTwoProductController@list')->middleware('rbac.permission:product.view');
			Route::get('delete/{id}','TypeTwoProductController@delete')->middleware('rbac.permission:product.delete');
			Route::get('edit/{id}','TypeTwoProductController@edit')->middleware('rbac.permission:product.view');
			Route::get('findCateType/{cate_id}','TypeTwoProductController@findType')->middleware('rbac.permission:product.view');
		});
		Route::group(['prefix'=>'type_three'], function(){
			Route::post('add','TypeThreeProductController@add')->middleware('rbac.permission:product.create');
			Route::post('list','TypeThreeProductController@list')->middleware('rbac.permission:product.view');
			Route::get('delete/{id}','TypeThreeProductController@delete')->middleware('rbac.permission:product.delete');
			Route::get('edit/{id}','TypeThreeProductController@edit')->middleware('rbac.permission:product.view');
			Route::get('findCateType/{type_two_id}','TypeThreeProductController@findType')->middleware('rbac.permission:product.view');
		});
	});
	Route::group(['prefix'=>'solution','namspace'=>"Solution"], function(){
		Route::post('list','SolutionController@list')->middleware('rbac.permission:solution.view');
		Route::post('create','SolutionController@create')->middleware('rbac.permission:solution.create');
		Route::get('edit/{id}','SolutionController@edit')->middleware('rbac.permission:solution.view');
		Route::get('delete/{id}','SolutionController@delete')->middleware('rbac.permission:solution.delete');
	});
	Route::group(['prefix'=>'project','namspace'=>"Project"], function(){
		Route::post('list','ProjectController@list')->middleware('rbac.permission:project.view');
		Route::post('create','ProjectController@create')->middleware('rbac.permission:project.create');
		Route::get('edit/{id}','ProjectController@edit')->middleware('rbac.permission:project.view');
		Route::get('delete/{id}','ProjectController@delete')->middleware('rbac.permission:project.delete');
		Route::post('bulk-delete','ProjectController@bulkDelete')->middleware('rbac.permission:project.delete');
		Route::post('bulk-duplicate','ProjectController@bulkDuplicate')->middleware('rbac.permission:project.create');
		Route::post('toggle-field','ProjectController@toggleField')->middleware('rbac.permission:project.update');
		Route::post('category/list','ProjectCateController@list')->middleware('rbac.permission:project.view');
		Route::post('category/create','ProjectCateController@create')->middleware('rbac.permission:project.create');
		Route::get('category/edit/{id}','ProjectCateController@edit')->middleware('rbac.permission:project.view');
		Route::get('category/delete/{id}','ProjectCateController@delete')->middleware('rbac.permission:project.delete');
	});
	Route::group(['prefix'=>'variant','namspace'=>"Variant"], function(){
		Route::post('list','VariantController@list')->middleware('rbac.permission:variant.view');
		Route::post('create','VariantController@create')->middleware('rbac.permission:variant.create');
		Route::get('edit/{id}','VariantController@edit')->middleware('rbac.permission:variant.view');
		Route::get('delete/{id}','VariantController@delete')->middleware('rbac.permission:variant.delete');
		Route::get('get-value/{id}','VariantController@getValue')->middleware('rbac.permission:variant.view');
	});
	Route::group(['prefix'=>'promotion','namspace'=>"Promotion"], function(){
		Route::post('list','PromotionController@list')->middleware('rbac.permission:promotion.view');
		Route::post('create','PromotionController@create')->middleware('rbac.permission:promotion.create');
		Route::get('edit/{id}','PromotionController@edit')->middleware('rbac.permission:promotion.view');
		Route::get('delete/{id}','PromotionController@delete')->middleware('rbac.permission:promotion.delete');
	});
	Route::group(['prefix'=>'service','namspace'=>"service"], function(){
		Route::post('list','ServiceController@list')->middleware('rbac.permission:service.view');
		Route::post('create','ServiceController@create')->middleware('rbac.permission:service.create');
		Route::get('edit/{id}','ServiceController@edit')->middleware('rbac.permission:service.view');
		Route::get('delete/{id}','ServiceController@delete')->middleware('rbac.permission:service.delete');
		Route::group(['prefix'=>'category'], function(){
			Route::post('add','ServiceCateController@add')->middleware('rbac.permission:service.create');
			Route::post('list','ServiceCateController@list')->middleware('rbac.permission:service.view');
			Route::get('edit/{id}','ServiceCateController@edit')->middleware('rbac.permission:service.view');
			Route::get('delete/{id}','ServiceCateController@delete')->middleware('rbac.permission:service.delete');
		});
	});
	Route::group(['prefix'=>'tag', 'namespace'=>'Tag'], function(){
		Route::post('add','TagController@add')->middleware('rbac.permission:tag.create');
		Route::post('list','TagController@list')->middleware('rbac.permission:tag.view');
		Route::get('edit/{id}','TagController@edit')->middleware('rbac.permission:tag.view');
		Route::get('delete/{id}','TagController@delete')->middleware('rbac.permission:tag.delete');
		Route::group(['prefix'=>'category'], function(){
			Route::post('add','TagCateController@add')->middleware('rbac.permission:tag.create');
			Route::post('list','TagCateController@list')->middleware('rbac.permission:tag.view');
			Route::get('delete/{id}','TagCateController@delete')->middleware('rbac.permission:tag.delete');
			Route::get('edit/{id}','TagCateController@edit')->middleware('rbac.permission:tag.view');
		});
	});
	Route::post('listSloganbanner','BannerAdsController@listSlogan')->middleware('rbac.permission:bannerads.view');
	Route::post('listAdsbanner','BannerAdsController@list')->middleware('rbac.permission:bannerads.view');
	Route::post('createAdsbanner','BannerAdsController@create')->middleware('rbac.permission:bannerads.create');
	Route::get('editAdsbanner/{id}','BannerAdsController@edit')->middleware('rbac.permission:bannerads.view');
	Route::get('deleteAdsbanner/{id}','BannerAdsController@delete')->middleware('rbac.permission:bannerads.delete');

	Route::group(['prefix'=>'reviewCus','namspace'=>"reviewCus"], function(){
		Route::post('list','ReviewCusController@list')->middleware('rbac.permission:review.view');
		Route::post('create','ReviewCusController@create')->middleware('rbac.permission:review.create');
		Route::get('edit/{id}','ReviewCusController@edit')->middleware('rbac.permission:review.view');
		Route::get('delete/{id}','ReviewCusController@delete')->middleware('rbac.permission:review.delete');
	});
	Route::group(['prefix'=>'blog', 'namespace'=>'Blog'], function(){
		Route::post('create','BlogController@create')->middleware('rbac.permission:blog.create');
		Route::post('list','BlogController@list')->middleware('rbac.permission:blog.view');
		Route::get('edit/{id}','BlogController@edit')->middleware('rbac.permission:blog.view');
		Route::get('delete/{id}','BlogController@delete')->middleware('rbac.permission:blog.delete');
		Route::post('bulk-delete','BlogController@bulkDelete')->middleware('rbac.permission:blog.delete');
		Route::post('bulk-status','BlogController@bulkStatus')->middleware('rbac.permission:blog.update');
		Route::post('bulk-duplicate','BlogController@bulkDuplicate')->middleware('rbac.permission:blog.create');
		Route::group(['prefix'=>'category'], function(){
			Route::post('add','BlogCategoryController@add')->middleware('rbac.permission:blog.create');
			Route::post('list','BlogCategoryController@list')->middleware('rbac.permission:blog.view');
			Route::get('edit/{id}','BlogCategoryController@edit')->middleware('rbac.permission:blog.view');
			Route::get('delete/{id}','BlogCategoryController@deleteCateBlog')->middleware('rbac.permission:blog.delete');
		});
		Route::group(['prefix'=>'type'], function(){
			Route::post('add','BlogTypegoryController@add')->middleware('rbac.permission:blog.create');
			Route::post('list','BlogTypegoryController@list')->middleware('rbac.permission:blog.view');
			Route::get('edit/{id}','BlogTypegoryController@edit')->middleware('rbac.permission:blog.view');
			Route::get('delete/{id}','BlogTypegoryController@deleteTypeBlog')->middleware('rbac.permission:blog.delete');
			Route::get('findtype/{id}','BlogTypegoryController@findTypeBlog')->middleware('rbac.permission:blog.view');
		});
	});
	Route::group(['prefix'=>'event', 'namespace'=>'Event'], function(){
		Route::post('create','EventController@create')->middleware('rbac.permission:event.create');
		Route::post('list','EventController@list')->middleware('rbac.permission:event.view');
		Route::get('edit/{id}','EventController@edit')->middleware('rbac.permission:event.view');
		Route::get('delete/{id}','EventController@delete')->middleware('rbac.permission:event.delete');
		Route::post('bulk-delete','EventController@bulkDelete')->middleware('rbac.permission:event.delete');
		Route::post('bulk-status','EventController@bulkStatus')->middleware('rbac.permission:event.update');
		Route::post('bulk-duplicate','EventController@bulkDuplicate')->middleware('rbac.permission:event.create');
		Route::group(['prefix'=>'category'], function(){
			Route::post('add','EventCategoryController@add')->middleware('rbac.permission:event.create');
			Route::post('list','EventCategoryController@list')->middleware('rbac.permission:event.view');
			Route::get('edit/{id}','EventCategoryController@edit')->middleware('rbac.permission:event.view');
			Route::get('delete/{id}','EventCategoryController@deleteCateEvent')->middleware('rbac.permission:event.delete');
		});
		Route::group(['prefix'=>'type'], function(){
			Route::post('add','EventTypeController@add')->middleware('rbac.permission:event.create');
			Route::post('list','EventTypeController@list')->middleware('rbac.permission:event.view');
			Route::get('edit/{id}','EventTypeController@edit')->middleware('rbac.permission:event.view');
			Route::get('delete/{id}','EventTypeController@deleteTypeEvent')->middleware('rbac.permission:event.delete');
			Route::get('findtype/{id}','EventTypeController@findTypeEvent')->middleware('rbac.permission:event.view');
		});
	});
	Route::group(['prefix'=>'course', 'namespace'=>'Course'], function(){
		Route::post('category/list','CourseCategoryController@list')->middleware('rbac.permission:course.view');
		Route::post('category/create','CourseCategoryController@create')->middleware('rbac.permission:course.create');
		Route::post('category/reorder','CourseCategoryController@reorder')->middleware('rbac.permission:course.update');
		Route::get('category/edit/{id}','CourseCategoryController@edit')->middleware('rbac.permission:course.view');
		Route::get('category/delete/{id}','CourseCategoryController@delete')->middleware('rbac.permission:course.delete');
		Route::post('create','CourseController@create')->middleware('rbac.permission:course.create');
		Route::post('reorder','CourseController@reorder')->middleware('rbac.permission:course.update');
		Route::post('list','CourseController@list')->middleware('rbac.permission:course.view');
		Route::get('edit/{id}','CourseController@edit')->middleware('rbac.permission:course.view');
		Route::get('delete/{id}','CourseController@delete')->middleware('rbac.permission:course.delete');
		Route::post('video/direct-upload','CourseVideoController@directUpload')->middleware('rbac.permission:course.create');
		Route::get('video/{uid}','CourseVideoController@show')->middleware('rbac.permission:course.view');
		Route::get('video/delete/{uid}','CourseVideoController@delete')->middleware('rbac.permission:course.delete');
		Route::post('order/list','CourseOrderController@list')->middleware('rbac.permission:course.view');
		Route::post('order/students','CourseOrderController@students')->middleware('rbac.permission:course.view');
		Route::post('order/customers','CourseOrderController@customers')->middleware('rbac.permission:course.view');
		Route::post('order/grant','CourseOrderController@grant')->middleware('rbac.permission:course.update');
		Route::post('order/confirm','CourseOrderController@confirm')->middleware('rbac.permission:course.update');
		Route::post('order/cancel','CourseOrderController@cancel')->middleware('rbac.permission:course.update');
		Route::post('order/access','CourseOrderController@access')->middleware('rbac.permission:course.update');
	});
	Route::group(['prefix'=>'collection', 'namespace'=>'Collection'], function(){
		Route::get('page','CollectionPageController@show')->middleware('rbac.permission:collection.view');
		Route::post('page','CollectionPageController@save')->middleware('rbac.permission:collection.update');
		Route::post('create','CollectionController@create')->middleware('rbac.permission:collection.create');
		Route::post('reorder','CollectionController@reorder')->middleware('rbac.permission:collection.update');
		Route::post('list','CollectionController@list')->middleware('rbac.permission:collection.view');
		Route::get('edit/{id}','CollectionController@edit')->middleware('rbac.permission:collection.view');
		Route::get('delete/{id}','CollectionController@delete')->middleware('rbac.permission:collection.delete');
	});
	Route::group(['prefix'=>'art-data', 'namespace'=>'Artist'], function(){
		Route::post('create','ArtistController@create')->middleware('rbac.permission:artdata.create');
		Route::post('list','ArtistController@list')->middleware('rbac.permission:artdata.view');
		Route::get('edit/{id}','ArtistController@edit')->middleware('rbac.permission:artdata.view');
		Route::get('delete/{id}','ArtistController@delete')->middleware('rbac.permission:artdata.delete');
		Route::group(['prefix'=>'category'], function(){
			Route::post('add','ArtistCategoryController@add')->middleware('rbac.permission:artdata.create');
			Route::post('list','ArtistCategoryController@list')->middleware('rbac.permission:artdata.view');
			Route::get('edit/{id}','ArtistCategoryController@edit')->middleware('rbac.permission:artdata.view');
			Route::get('delete/{id}','ArtistCategoryController@delete')->middleware('rbac.permission:artdata.delete');
		});
		Route::group(['prefix'=>'type'], function(){
			Route::post('add','ArtistTypeController@add')->middleware('rbac.permission:artdata.create');
			Route::post('list','ArtistTypeController@list')->middleware('rbac.permission:artdata.view');
			Route::get('edit/{id}','ArtistTypeController@edit')->middleware('rbac.permission:artdata.view');
			Route::get('delete/{id}','ArtistTypeController@delete')->middleware('rbac.permission:artdata.delete');
			Route::get('find/{slug}','ArtistTypeController@findByCategory')->middleware('rbac.permission:artdata.view');
		});
		Route::group(['prefix'=>'document'], function(){
			Route::post('save','ArtDocumentController@save')->middleware('rbac.permission:artdata.create');
			Route::post('list','ArtDocumentController@list')->middleware('rbac.permission:artdata.view');
			Route::get('edit/{id}','ArtDocumentController@edit')->middleware('rbac.permission:artdata.view');
			Route::get('delete/{id}','ArtDocumentController@delete')->middleware('rbac.permission:artdata.delete');
			Route::post('upload','ArtDocumentController@upload')->middleware('rbac.permission:artdata.create');
			Route::post('category/save','ArtDocumentCategoryController@save')->middleware('rbac.permission:artdata.create');
			Route::post('category/list','ArtDocumentCategoryController@list')->middleware('rbac.permission:artdata.view');
			Route::get('category/delete/{id}','ArtDocumentCategoryController@delete')->middleware('rbac.permission:artdata.delete');
		});
		Route::group(['prefix'=>'post'], function(){
			Route::post('save','ArtistPostController@save')->middleware('rbac.permission:artdata.create');
			Route::post('list','ArtistPostController@list')->middleware('rbac.permission:artdata.view');
			Route::get('edit/{id}','ArtistPostController@edit')->middleware('rbac.permission:artdata.view');
			Route::get('delete/{id}','ArtistPostController@delete')->middleware('rbac.permission:artdata.delete');
		});
	});
	Route::group(['prefix'=>'page_content'], function(){
		Route::post('create','PageContentController@create')->middleware('rbac.permission:pagecontent.create');
		Route::post('list','PageContentController@list')->middleware('rbac.permission:pagecontent.view');
		Route::get('edit/{quiz_id}/{language}','PageContentController@edit')->middleware('rbac.permission:pagecontent.view');
		Route::get('delete/{quiz_id}','PageContentController@deletePageContent')->middleware('rbac.permission:pagecontent.delete');
	});
	Route::group(['prefix'=>'website','namespace'=>'Website'], function(){
		Route::post('banner','BannerController@createOrUpdate')->middleware('rbac.permission:website.update');
		Route::get('list-banner','BannerController@list')->middleware('rbac.permission:website.view');
		Route::post('partner','PartnerController@createOrUpdate')->middleware('rbac.permission:website.update');
		Route::post('prize','PartnerController@createOrUpdatePrize')->middleware('rbac.permission:website.update');
		Route::get('list-partner','PartnerController@listPartner')->middleware('rbac.permission:website.view');
		Route::get('list-prize','PartnerController@listPrize')->middleware('rbac.permission:website.view');
		Route::get('setting','SettingController@setting')->middleware('rbac.permission:website.view');
		Route::get('crm-logo','SettingController@crmLogo');
		Route::post('save-setting','SettingController@postsetting')->middleware('rbac.permission:website.update');
		Route::post('founder','FounderController@createOrUpdate')->middleware('rbac.permission:website.update');
		Route::get('list-founder','FounderController@list')->middleware('rbac.permission:website.view');
		Route::post('video','VideoController@createOrUpdateVideo')->middleware('rbac.permission:website.update');
		Route::get('list-video','VideoController@listVideo')->middleware('rbac.permission:website.view');
		Route::post('albumaffter','AlbumAffterController@createOrUpdateAlbumAffter')->middleware('rbac.permission:website.update');
		Route::get('list-albumaffter','AlbumAffterController@listAlbumAfftero')->middleware('rbac.permission:website.view');
		Route::post('why-choose','WhyChooseController@createOrUpdate')->middleware('rbac.permission:website.update');
		Route::get('list-why-choose','WhyChooseController@list')->middleware('rbac.permission:website.view');
		Route::post('process-step','ProcessStepController@createOrUpdate')->middleware('rbac.permission:website.update');
		Route::get('list-process-step','ProcessStepController@list')->middleware('rbac.permission:website.view');
		Route::post('faq','FaqController@createOrUpdate')->middleware('rbac.permission:website.update');
		Route::get('list-faq','FaqController@list')->middleware('rbac.permission:website.view');
		Route::get('about-page','AboutPageController@show')->middleware('rbac.permission:website.view');
		Route::post('about-page','AboutPageController@save')->middleware('rbac.permission:website.update');
		Route::get('shipping-rates','ShippingRateController@show')->middleware('rbac.permission:website.view');
		Route::post('shipping-rates','ShippingRateController@save')->middleware('rbac.permission:website.update');
		Route::get('shipping/continents','ShippingRateController@continents')->middleware('rbac.permission:website.view');
		Route::post('shipping/continents','ShippingRateController@saveContinent')->middleware('rbac.permission:website.update');
		Route::post('shipping/continents/delete/{id}','ShippingRateController@deleteContinent')->middleware('rbac.permission:website.update');
		Route::get('shipping/countries','ShippingRateController@countries')->middleware('rbac.permission:website.view');
		Route::post('shipping/countries','ShippingRateController@saveCountry')->middleware('rbac.permission:website.update');
		Route::post('shipping/countries/delete/{id}','ShippingRateController@deleteCountry')->middleware('rbac.permission:website.update');
	});
	Route::group(['prefix'=>'customer','namespace'=>'Customer'], function(){
		Route::post('list','CustomerController@list')->middleware('rbac.permission:customer.view');
		Route::post('add','CustomerController@create')->middleware('rbac.permission:customer.create');
		Route::get('edit/{id}','CustomerController@getEdit')->middleware('rbac.permission:customer.view');
		Route::post('active','CustomerController@activeCustomer')->middleware('rbac.permission:customer.update');
		Route::post('changeStatus','CustomerController@changeStatus')->middleware('rbac.permission:customer.update');
		Route::post('edit-profile','CustomerController@postEdit')->middleware('rbac.permission:customer.update');
	});
	
	Route::group(['prefix'=>'home', 'middleware' => 'rbac.permission:dashboard.view'], function(){
		Route::post('chart','HomeController@chart');
		Route::get('revenue','HomeController@revenue');
		Route::get('statistical-bill','HomeController@statisticalBill');
		Route::get('overview','HomeController@overview');
		Route::get('analytics',function(){
			$analyticsData = Analytics::fetchVisitorsAndPageViews(Period::days(7));
			$data = [];
			if(count($analyticsData) > 0 ){
				foreach($analyticsData as $item){
					$obj = new \stdClass;
					$obj->label = $item['date']->date;
					$obj->value = $item['pageViews'];
					$data[] = $obj;
				}
			}
			return response()->json([
				'data'=> $data,
				'message' => 'success'
			]);
		});
		Route::post('search_navbar','HomeController@searchNavbar');
	});
});
