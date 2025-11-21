<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{

    public function index()
    {
        $doctors = User::query()
            ->where('user_type_id', User::TYPE_USER_DOCTOR)
            ->get();
        return view('dashboard.admin.doctor.list',['doctors' => $doctors]);
    }

    public function active($doctor_id)
    {
        $doctor = User::find($doctor_id);
        if(
            !$doctor instanceof User ||
            $doctor->user_type_id !== User::TYPE_USER_DOCTOR ||
            $doctor->status_id !== User::Status_INACTIVE
        ){
            abort(404);
        }
        $doctor->activate();
        return back();
    }
    public function inactive($doctor_id)
    {
        $doctor = User::find($doctor_id);
        if(
            !$doctor instanceof User ||
            $doctor->user_type_id !== User::TYPE_USER_DOCTOR ||
            $doctor->status_id !== User::Status_ACTIVE
        ){
            abort(404);
        }
        $doctor->inactivate();
        return back();
    }



    public function create()
    {
        return view('dashboard.admin.doctor.form');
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
            'title' => [
                'required'
            ],
            'image' => [
                'required',
                'image',
                'file',
                'max:2048',
            ]

        ]);

        User::AddDoctor(
            $request->get('full_name'),
            $request->get('mobile'),
            $request->get('title'),
            User::Status_ACTIVE,
            $request->image->getPathname()
        );
        return redirect(route('dashboard.admin.doctor.index'));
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
        $user = User::getDoctor($id);
        return view('dashboard.admin.doctor.form', ['user' => $user]);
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
            'title' => [
                'required'
            ],
            'image' => [
                'image',
                'file',
                'max:2048',
            ]

        ]);

        $user = User::getDoctor($id);
        if(!$user instanceof  User){
            abort(404);
        }
        $user->full_name = $request->get('full_name');
        $user->mobile = $request->get('mobile');
        $user->title = $request->get('title');
        if($request->has('image')){
            $user->image()->first()->remove();
            $image_path = $request->image->getPathname();
            $image_name = basename($image_path);
            $user_image = File::upload(
                $image_name,
                $image_path,
                true
            );
            $user->image = $user_image->id;
        }
        $user->save();

        return redirect(route('dashboard.admin.doctor.index'));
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
