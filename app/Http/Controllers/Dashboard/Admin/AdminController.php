<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{

    public function index()
    {
        $admins = User::query()
            ->where('user_type_id', User::TYPE_USER_ADMIN)
            ->get();
        return view('dashboard.admin.admin.list',['admins' => $admins]);
    }

    public function active($admin_id)
    {
        $admin = User::find($admin_id);
        if(
            !$admin instanceof User ||
            $admin->user_type_id !== User::TYPE_USER_ADMIN ||
            $admin->status_id !== User::Status_INACTIVE
        ){
            abort(404);
        }
        $admin->activate();
        return back();
    }
    public function inactive($admin_id)
    {
        $admin = User::find($admin_id);
        if(
            !$admin instanceof User ||
            $admin->user_type_id !== User::TYPE_USER_ADMIN ||
            $admin->status_id !== User::Status_ACTIVE
        ){
            abort(404);
        }
        $admin->inactivate();
        return back();
    }



    public function create()
    {
        return view('dashboard.admin.admin.form');
    }


    public function store(Request $request)
    {
        $request->validate([
            'mobile' => [
                'required',
                'numeric',
                'digits:11',
                Rule::unique('users', 'mobile')
            ],
            'full_name' => [
                'required'
            ],
        ]);

        User::AddAdmin(
            $request->get('full_name'),
            $request->get('mobile')
        );
        return redirect(route('dashboard.admin.admin.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        $user = User::getAdmin($id);
        if(!$user instanceof User){
            abort(404);
        }
        return view('dashboard.admin.admin.form', ['user' => $user]);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'mobile' => [
                'required',
                'numeric',
                'digits:11',
                Rule::unique('users', 'mobile')->ignore($id)
            ],
            'full_name' => [
                'required'
            ],
        ]);

        $user = User::getAdmin($id);
        if(!$user instanceof  User){
            abort(404);
        }
        $user->full_name = $request->get('full_name');
        $user->mobile = $request->get('mobile');
        $user->save();

        return redirect(route('dashboard.admin.admin.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
