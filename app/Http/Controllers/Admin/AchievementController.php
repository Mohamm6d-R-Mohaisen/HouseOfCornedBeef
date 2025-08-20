<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Achievement\CreateAchievementRequest;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Traits\SaveImageTrait;

class AchievementController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        $this->middleware('permission:view_achievements|add_achievements', ['only' => ['index','store']]);
        $this->middleware('permission:add_achievements', ['only' => ['create','store']]);
        $this->middleware('permission:edit_achievements', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_achievements', ['only' => ['destroy']]);
    }
    
    public function index()
    {
        $achievements = Achievement::orderBy('id','DESC')->get();
        return view('admin.achievements.index', compact('achievements'));
    }
    
    public function datatable(Request $request) 
    {
        $items = Achievement::query()->orderBy('id', 'DESC');
        return $this->filterDataTable($items, $request);
    }

    public function create()
    {
        return view('admin.achievements.create');
    }
    
    public function store(CreateAchievementRequest $request)
    {
        try {
            DB::beginTransaction();
            $data = $request->only(['year', 'title']);
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = $this->uploadImage($request->file('image'), 'achievement_images');
            }
            
            Achievement::create($data);
            DB::commit();
            return $this->response_api(200, __('admin.form.added_successfully'), '');
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(400, $this->exMessage($e));
        }
    }
    
    public function edit($id)
    {
        $achievement = Achievement::findOrFail($id);
        return view('admin.achievements.create', compact('achievement'));
    }
    
    public function update(CreateAchievementRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $data = $request->only(['year', 'title']);
            $achievement = Achievement::findOrFail($id);
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = $this->uploadImage($request->file('image'), 'achievement_images');
            }
            
            $achievement->update($data);
            DB::commit();
            return $this->response_api(200, __('admin.form.updated_successfully'), '');
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(400, $this->exMessage($e));
        }
    }
    
    public function destroy($id)
    {
        $achievement = Achievement::findOrFail($id);
        
        // Delete image if exists
        if ($achievement->image && Storage::disk('public')->exists($achievement->image)) {
            Storage::disk('public')->delete($achievement->image);
        }
        
        $achievement->delete();
        return $this->response_api(200, __('admin.form.deleted_successfully'), '');
    }
}
