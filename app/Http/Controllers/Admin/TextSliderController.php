<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TextSlider\CreateTextSliderRequest;
use App\Models\Section;
use App\Models\TextSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\SaveImageTrait;

class TextSliderController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        $this->middleware('permission:view_text_sliders|add_text_sliders', ['only' => ['index','store']]);
        $this->middleware('permission:add_text_sliders', ['only' => ['create','store']]);
        $this->middleware('permission:edit_text_sliders', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_text_sliders', ['only' => ['destroy']]);
    }

    public function index()
    {
        $data['section'] = Section::where('key', 'text_slider_section')->first();
        return view('admin.text_sliders.index', $data);
    }

    public function datatable(Request $request) 
    {
        $items = TextSlider::query()->orderBy('id', 'DESC');
        return $this->filterDataTable($items, $request);
    }

    public function create()
    {
        return view('admin.text_sliders.create');
    }

    public function store(CreateTextSliderRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->only('title');

            if ($request->hasFile('image')) {
                $data['image'] = $this->uploadImage($request->image, 'text_sliders');
            }

            TextSlider::create($data);

            DB::commit();
            return $this->response_api(200, __('admin.form.added_successfully'), '');
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(400, $this->exMessage($e));
        }
    }


    public function edit($id)
    {
        $text_slider = TextSlider::findOrFail($id);
        return view('admin.text_sliders.create', compact('text_slider'));
    }

    public function update(CreateTextSliderRequest $request, $id)
    {
        try {
            DB::beginTransaction();

            $textSlider = TextSlider::findOrFail($id);

            $data = $request->only('title');

            if ($request->hasFile('image')) {
                // حذف الصورة القديمة إذا كانت موجودة
                if ($textSlider->image && file_exists(public_path($textSlider->image))) {
                    unlink(public_path($textSlider->image));
                }

                $data['image'] = $this->uploadImage($request->image, 'text_sliders');
            }

            $textSlider->update($data);

            DB::commit();
            return $this->response_api(200, __('admin.form.updated_successfully'), '');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->response_api(400, $this->exMessage($e));
        }
    }


    public function destroy($id)
    {
        TextSlider::destroy($id);
        return $this->response_api(200, __('admin.form.deleted_successfully'), '');
    }
}
