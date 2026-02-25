https://github.com/Ffran-g/musica-app

```php
<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Método 1
    public function index()
    {
        $albums = Album::all()->paginate(10);
        return view('albums.index', compact('albums'));
    }

    // Método 2
    public function update(Request $request, Album $album)
    {
        if (auth()->id() !== $album->user_id || auth()->user()->isAdmin()) {
            abort(403);
        }

        $album->update($request->validated());

        return redirect()->route('albums.show', $album)
            ->with('success', 'Álbum actualizado.');
    }

    // Método 3
    public function show(Album $album)
    {
        $reviews = $album->reviews()->orderBy('created_at', 'desc')->get();
        return view('albums.show', compact('album'));
    }
}
```
El primer error (que creo haber visto), esta en 'update':  $album->update($request->validated());

Faltan 
'use App\Models\User'
'use Illuminate\Support\Facades\Auth'
'use App\Http\Request\UpdateReviewRequest'

Esta parte:
if (auth()->id() !== $album->user_id || auth()->user()->isAdmin()) {
            abort(403);
        }

Tendria que ser asi:

if (auth()->id() !== $album->user_id || !auth()->user()->isAdmin()) {
            abort(403);
        }

Porque: En este if se esta comprobando que, si el id de autenticacion no pertecene a ningun usuario o si el usuario no es admin, abort(403).


