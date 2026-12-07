<?php

namespace App\Http\Controllers;

use App\Models\InteriorBanner;
use App\Models\SceneryBanner;
use App\Models\Venue;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // jgn lupa ini utk delete image

class ExploreController extends Controller
{
    public function viewVenue()
    {
        $interior = InteriorBanner::first();
        $scenery = SceneryBanner::first();          //FRAGMENT, membuat ketika mau memunculkan data berikut nya misal dari 9 ke 18, maka halaman nya langsung ke section 'aboutUs-section' di VenuePage.blade.php pada baris 57, tanpa FRAGMENT maka malah ke bagian paling atas pov nya walaupun datanya ikut berubah.
        $venue = Venue::orderBy('id')->paginate(9)->fragment('aboutUs-section');


        return view('VenuePage',[
        'interior' => $interior,
        'scenery' => $scenery,
        'venues'=> $venue
        ]);
    }

    public function indexAdmin(Request $request) {
        $search = $request->query('search', '');
        $portfolios = Venue::where('titlePlace', 'like',  
        '%' . $search . '%')->orderBy('id')->paginate(10)->withQueryString();
        return view('index-search.venueIndexAdmin', compact('portfolios'));
    }

    public function view()
    {
        $portfolios = Venue::orderBy('id')->paginate(10);
        return view('dashboard-editView.Venue.listVenue',[
            'portfolios' => $portfolios
        ] );
    }


    public function index(Request $request) {
        $search = $request->query('search', ''); //'' diggunakan SAAT user tidak memasukan search apapun, maka '' ini sebagai nilai default yang bertujuan untuk menampilkan semua data, instead mengembalikan null
        $venues = Venue::where('titlePlace', 'like',  //ditambahin operator'like' ini karena sebelumnya gaada operator ini maka laravel nya bakal nyari sama persis yang di input di form nya, terus meskipun kamu ketik judul nya sama persis 'qwe' gitu tetap tidak muncul karena di db yang dicari bukan 'qwe' tapi '%'qwe%' dan ngasi function 'like' itu biar bisa munculin judul yang mirip dengan yang kamu search
        '%' . $search . '%')->orderBy('id')->paginate(9)->withQueryString();
        return view('index-search.venueIndex', compact('venues'));
    }


    public function create()
    {
        return view('dashboard-editView.Venue.createVenue');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'titlePlace' => 'required|string|max:50|min:1',
        'descriptionPlace' => 'nullable|string|max:1200',
        'image'  => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')
            ->store('venue', 'public');
        }
        Venue::create($data);

        return redirect('/dashboard/view/list-portfolio/');
    }

    public function destroy(Venue $portfolio)
    {
        if ($portfolio->image) { 
        Storage::disk('public')->delete($portfolio->image); 
        }

        $portfolio->delete();    

        return redirect('/dashboard/view/list-portfolio/');
    }



    public function edit(Venue $portfolio)
    {
        return view('dashboard-editView.Venue.updateVenue', compact('portfolio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venue $portfolio)
    {
        $data = $request->validate([
        'titlePlace' => 'required|string|max:50',
        'descriptionPlace' => 'nullable|string|max:1200',
        'image'  => 'nullable|image|max:2048',
        ]);

            if ($request->hasFile('image')) {
                $old = $portfolio->image;
                $data['image'] = $request->file('image')
                ->store('venue', 'public');

            if ($old) Storage::disk('public')->delete($old);
            }

            $portfolio->update($data);

    return redirect('/dashboard/view/list-portfolio/');
    }
}
