<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller {
    public function index() {
        $announcements = Announcement::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }

    public function create() { 
        return view('admin.announcements.form'); 
    }
    
    public function store(Request $request) {
        $data = $request->validate(['title' => 'required', 'content' => 'required']);
        Announcement::create($data);
        return redirect()->route('admin.announcements.index')->with('success', 'Đăng thông báo thành công!');
    }

    public function edit($id) {
        $announcement = Announcement::findOrFail($id);
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(Request $request, $id) {
        $announcement = Announcement::findOrFail($id);
        $data = $request->validate(['title' => 'required', 'content' => 'required']);
        $announcement->update($data);
        return redirect()->route('admin.announcements.index')->with('success', 'Cập nhật thông báo thành công!');
    }
    
    public function destroy($id) {
        Announcement::destroy($id);
        return back()->with('success', 'Đã xóa thông báo!');
    }
}