<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\CreateMenuRequest;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\SaveImageTrait;

class MenuController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        $this->middleware('permission:view_menus|add_menus', ['only' => ['index','store']]);
        $this->middleware('permission:add_menus', ['only' => ['create','store']]);
        $this->middleware('permission:edit_menus', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_menus', ['only' => ['destroy']]);
    }

    public function index()
    {
        $data['section'] = Section::where('key', 'menu_section')->first();

        return view('admin.menus.index',$data);
    }

    public function datatable(Request $request) 
    {
        $items = Menu::query()->orderBy('id', 'DESC');
        return $this->filterDataTable($items, $request);
    }

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(CreateMenuRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image'] = $this->uploadImage($request->image, 'menus');
            }

            $menu = Menu::create($data);
            if ($request->filled('items')) {
                foreach ($request->items as $item) {
                    $itemData = [
                        'title'       => $item['title'],
                        'description' => $item['description'] ?? null,
                        'price'       => $item['price'],
                        'order'       => $item['order'] ?? 0,
                        'is_home'     => isset($item['is_home']) ? (bool)$item['is_home'] : false,
                    ];
                    if (isset($item['image']) && $item['image'] instanceof \Illuminate\Http\UploadedFile) {
                        $itemData['image'] = $this->uploadImage($item['image'], 'menu_items');
                    }
                    $menu->items()->create($itemData);
                }
            }

            DB::commit();
            return $this->response_api(200, __('admin.form.added_successfully'), '');
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(400, $this->exMessage($e));
        }
    }


    public function edit($id)
    {
        $data['menu'] = Menu::findOrFail($id);
        return view('admin.menus.create', $data);
    }

    public function update(CreateMenuRequest $request, Menu $menu)
    {
        
        DB::beginTransaction();
        try {
            
            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image'] = $this->uploadImage($request->image, 'menus');
            }

            $menu->update($data);
             // تخزين الصور الحالية مؤقتًا قبل حذف العناصر
    // تخزين الصور الحالية مؤقتًا قبل حذف العناصر
    $existingItems = $menu->items()->get(); // استرجاع جميع العناصر الحالية
    $itemImages = []; // مصفوفة لتخزين الصور الحالية مؤقتًا
    foreach ($existingItems as $existingItem) {
        $itemImages[$existingItem->id] = $existingItem->image;
    }

            $menu->items()->delete();

            if ($request->filled('items')) {
                foreach ($request->items as $item) {
                    $itemData = [
                        'title'       => $item['title'],
                        'description' => $item['description'] ?? null,
                        'price'       => $item['price'],
                        'order'       => $item['order'] ?? 0,
                        'is_home'     => isset($item['is_home']) ? (bool)$item['is_home'] : false,
                    ];  // إدارة الصور
                    if (isset($item['image']) && $item['image'] instanceof \Illuminate\Http\UploadedFile) {
                        // تحميل صورة جديدة
                        $itemData['image'] = $this->uploadImage($item['image'], 'menu_items');
                    } elseif (isset($item['current_image'])) {
                        // استخدام الصورة الحالية إذا تم إرسالها في المدخل المخفي
                        $itemData['image'] = $item['current_image'];
                    } 
                    
                   
                    $menu->items()->create($itemData);
                }
            }

            DB::commit();
            return $this->response_api(200, __('admin.form.updated_successfully'), '');
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(400, $this->exMessage($e));
        }
    }

    public function destroy($id)
    {
        Menu::destroy($id);
        return $this->response_api(200, __('admin.form.deleted_successfully'), '');
    }

    public function activateIsHome($id)
    {
        $item = Menu::findOrFail($id);
        if (empty($item)) {
            return $this->response_api(400, __('admin.form.not_existed'), '');
        }
        $item->is_home = 1 - $item->is_home;
        $item->save();
        return $this->response_api(200,  __('admin.form.status_changed_successfully'), '');
    }

    public function activateItemIsHome($id)
    {
        $item = \App\Models\MenuItem::findOrFail($id);
        if (empty($item)) {
            return $this->response_api(400, __('admin.form.not_existed'), '');
        }
        $item->is_home = 1 - $item->is_home;
        $item->save();
        return $this->response_api(200,  __('admin.form.status_changed_successfully'), '');
    }

    // public function activate($id)
    // {
    //     $item = Menu::findOrFail($id);
    //     if (empty($item)) {
    //         return $this->response_api(400, __('admin.form.not_existed'), '');
    //     }
    //     $item->status = 1 - $item->status;
    //     $item->save();
    //     return $this->response_api(200,  __('admin.form.status_changed_successfully'), '');
    // }
}
