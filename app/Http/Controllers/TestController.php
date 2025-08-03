<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $test = Test::get();
        return $test;

        // $test = Test::find(1);
        //return $test->meta_data;

        // show the data only one filed
        // $test = Test::find(1);
        // return $test->meta_data['name'];

        // use the orderBy method
        // $test = Test::orderBy('meta_data->name')->get();
        // return $test;

        // use the nested data show
        // $test = Test::find(3);
        // return $test->meta_data['address']['city'];


        // use the where method
        // $test = Test::where('meta_data->name', 'Balram')->get();
        // return $test;

        // use the like method
        // $test = Test::where('meta_data->name', 'like', '%s%')->get();
        // return $test;

        //  use the wherejsonContains method
        // $test = Test::whereJsonContains('meta_data', ['name' => 'Balram'])->get();
        // return $test;


        // use the wherejsonLength method (name is set value -> 1,name is not set value -> 0)
        // $test = Test::whereJsonLength('meta_data->name', 1)->get();
        // return $test;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $test = new Test();
        $test->meta_data = [
            'name' => 'Balram',
            'email' => 'balram@.com',
            'mobile_number' => '1234567890',
            'age' => 25
        ];
        $test->save();

        // use the defferent way
        // $test = Test::create([
        //     'meta_data' => [
        //         'name' => 'Sona',
        //         'email' => 'sona@.com',
        //         'mobile_number' => '7894561230',
        //         'age' => 21
        //     ]
        // ]);

        // use the nested array
        // $test = Test::create([
        //     'meta_data' => [
        //         'name' => 'Rani',
        //         'email' => 'rani@.com',
        //         'mobile_number' => '79487561230',
        //         'age' => 21,
        //         'address' => [
        //             'street' => "#123 KK Road",
        //             'city' => "Pune",
        //             'state' => "Maharashtra",
        //             'country' => "India"
        //         ]
        //     ]
        // ]);

        // update data in the database

        // $test = Test::where('id', 3)->update([
        //     'meta_data->email' => 'rani@gmail.com'
        // ]);

        // update data in defferent way (use the this method than go to the model file and use the ('meta_data' => AsArrayObject::class);

        // $test = Test::find(2);
        // $test->meta_data['name'] = 'Soan Panda';
        // $test->save();


        // update the nested array
        // $test = Test::where('id', 3)->update([
        //     'meta_data->address->city' => 'Green Park',
        //     'meta_data->address->state' => 'Delhi',
        // ]);


        // delete data in the database (Attribute data)
        // $test = Test::find(3);
        // $test->meta_data = collect($test->meta_data)->forget('email');
        // $test->save();




    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
