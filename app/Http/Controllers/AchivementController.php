<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Achivement;

class AchivementController extends Controller
{
    public function view()
    {
        $achivements = Achivement::orderBy('id')->paginate(10);
        return view('dashboard-editView.Achivement.listAchivement',[
            'achivements' => $achivements
        ] );
    }

    public function index(Request $request) {
        $search = $request->query('search', ''); //'' diggunakan SAAT user tidak memasukan search apapun, maka '' ini sebagai nilai default yang bertujuan untuk menampilkan semua data, instead mengembalikan null
        $achivements = Achivement::where('titleDesc', 'like',  //ditambahin operator'like' ini karena sebelumnya gaada operator ini maka laravel nya bakal nyari sama persis yang di input di form nya, terus meskipun kamu ketik judul nya sama persis 'qwe' gitu tetap tidak muncul karena di db yang dicari bukan 'qwe' tapi '%'qwe%' dan ngasi function 'like' itu biar bisa munculin judul yang mirip dengan yang kamu search
        '%' . $search . '%')->orderBy('id')->paginate(10)->withQueryString();
        return view('index-search.achivementIndex', compact('achivements'));
    }

    public function create()
    {
        return view('dashboard-editView.Achivement.createAchivement');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'titleDesc' => 'required|string|max:50',
        'subTitleDesc' => 'nullable|string|max:150',
        'desc'  => 'required|string|max:750',
        ]);

        Achivement::create($data);

        return redirect('/dashboard/view/list-achivement/');
    }
    public function destroy(Achivement $achivement)
    {
        $achivement->delete();   
        return redirect('/dashboard/view/list-achivement/');
    }

    public function edit(Achivement $achivement)
    {
        return view('dashboard-editView.Achivement.updateAchivement', compact('achivement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Achivement $achivement)
    {
        $data = $request->validate([
        'titleDesc' => 'required|string|max:50|min:1',
        'subTitleDesc' => 'nullable|string|max:150',
        'desc' => 'required|string|max:750|min:1',
        ]);

        $achivement->update($data);

    return redirect('/dashboard/view/list-achivement/');
    }

}
