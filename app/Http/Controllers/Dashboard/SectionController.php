<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSectionRequest;

class SectionController extends Controller
{

    public function index()
    {
        $sections = Section::all();
        return view('sections.section',compact('sections'));
    }


    public function create()
    {
        //
    }


    public function store(StoreSectionRequest $request)
    {
                Section::create([
                'section_name' => $request->section_name,
                'description' => $request->description,
                'created_by' => auth()->user()->name,
            ]);
            session()->flash('Add','تم اضافة القسم بنجاح');
            return redirect()->route('sections.index');

    }

    public function show(Section $section)
    {
        //
    }


    public function edit(Section $section)
    {
        //
    }


    public function update(StoreSectionRequest $request)
    {
    $id = $request->id;

        $section = Section::findorFail($id);
        $section->update([
            'section_name'=>$request->section_name,
            'description'=>$request->description,
        ]);

            session()->flash('Add','تم تعديل القسم بنجاح');
            return redirect()->route('sections.index');
    }


    public function destroy($id)
    {

       $section = Section::findorFail($id)->delete();
                   session()->flash('Add','تم حذف القسم بنجاح');
            return redirect()->route('sections.index');
    }
}
