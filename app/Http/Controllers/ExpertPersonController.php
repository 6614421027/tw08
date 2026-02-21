<?php

namespace App\Http\Controllers;

use App\Models\Communities;
use App\Models\ExpertPerson;
use App\Models\Community;
use Illuminate\Http\Request;

class ExpertPersonController extends Controller
{
    // แสดงข้อมูลทั้งหมด
    public function index()
    {
        $experts = ExpertPerson::with('community')->get();
        return view('expert_person.index', compact('experts'));
    }

    // หน้าเพิ่มข้อมูล
    public function create()
    {
        $communities = Communities::all();
        return view('expert_person.create', compact('communities'));
    }

    // บันทึกข้อมูล
    public function store(Request $request)
    {
        $request->validate([
            'fname' => 'required',
            'lname' => 'required',
            'description' => 'required',
            'community_id' => 'required'
        ]);

        ExpertPerson::create($request->all());

        return redirect()->route('expert_person.index')
                         ->with('success','เพิ่มข้อมูลเรียบร้อย');
    }

    // แสดงรายละเอียด
    public function show($id)
    {
        $expert = ExpertPerson::with('community')->findOrFail($id);
        return view('expert_person.show', compact('expert'));
    }

    // หน้าแก้ไข
    public function edit($id)
    {
        $expert = ExpertPerson::findOrFail($id);
        $communities = Communities::all();
        return view('expert_person.edit', compact('expert','communities'));
    }

    // อัปเดตข้อมูล
    public function update(Request $request, $id)
    {
        $expert = ExpertPerson::findOrFail($id);
        $expert->update($request->all());

        return redirect()->route('expert_person.index')
                         ->with('success','แก้ไขข้อมูลเรียบร้อย');
    }

    // ลบข้อมูล
    public function destroy($id)
    {
        ExpertPerson::findOrFail($id)->delete();

        return redirect()->route('expert_person.index')
                         ->with('success','ลบข้อมูลเรียบร้อย');
    }
}
