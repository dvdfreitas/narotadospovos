<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;


class StoryController extends Controller
{
    /**
     * /noticias: a mais recente e a que está em destaque no topo, e por
     * baixo todas as outras, com páginas e filtro por ano.
     *
     * As duas do topo saem da lista em todas as páginas, e não só na
     * primeira: se saíssem só na primeira, a segunda página começava com
     * uma notícia que já tinha aparecido.
     *
     * Com um ano escolhido não há topo — quem filtra quer a lista.
     */
    public function index(Request $request)
    {
        $years = Story::published()->pluck('date')
            ->map(fn ($date) => (int) substr($date, 0, 4))
            ->unique()
            ->values();

        $year = $years->contains($request->integer('ano')) ? $request->integer('ano') : null;

        $latest = $featured = null;

        if ($year === null && $latest = Story::published()->with('categories')->first()) {
            // A marcada mais recente; sem nenhuma marcada, a segunda mais
            // recente, para o topo não ficar coxo. O is_featured tem de vir
            // antes da data na ordenação, daí o reorder.
            $featured = Story::published()->with('categories')
                ->whereKeyNot($latest->id)
                ->reorder()
                ->orderByDesc('is_featured')
                ->orderByDesc('date')
                ->orderByDesc('id')
                ->first();
        }

        $stories = Story::published()
            ->with('categories')
            ->when($year, fn ($q) => $q->whereYear('date', $year))
            ->whereNotIn('id', array_filter([$latest?->id, $featured?->id]))
            ->paginate(12)
            ->withQueryString();

        return view('stories.index', compact('stories', 'latest', 'featured', 'years', 'year'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('stories.create', compact('categories'));
    }

    /**
     * A página genérica da notícia, desenhada a partir da base de dados.
     * A coluna lateral leva outras notícias recentes — antes tinha texto
     * de exemplo escrito à mão.
     */
    public function show(Story $story)
    {
        $others = Story::published()
            ->whereKeyNot($story->id)
            ->limit(3)
            ->get();

        return view('stories.show', compact('story', 'others'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'     => ['required', 'string', 'max:255'],
            'subtitle'  => ['nullable', 'string', 'max:255'],
            'summary'   => ['required', 'string', 'max:65535'],
            'image'     => [
                'nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048',
                'dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000'
            ],
            'date'      => ['required', 'date', 'date_format:Y-m-d'],
            // Caminho de uma vista em resources/views/stories, ou uma página
            // do site começada por /. Vazio: o site monta a página sozinho.
            'url'       => ['nullable', 'string', 'max:255'],
            'category_id'   => ['nullable', 'array'],
            'category_id.*' => ['exists:categories,id'],
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image'] = $this->storeImage($request->file('image'), $validatedData['date']);
        }

        $validatedData['slug'] = Str::slug($validatedData['title']);

        $story = Story::create($validatedData);

        if (isset($validatedData['category_id'])) {
            $story->categories()->attach($validatedData['category_id']);
        }

        return redirect('stories');
    }

    public function edit(Story $story)
    {
        $categories = Category::all();
        return view('stories.edit', compact('story', 'categories'));
    }

    public function update(Request $request, Story $story)
    {
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:65535'],
            'image' => [
                'nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048',
                'dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000'
            ],
            'date' => ['required', 'date', 'date_format:Y-m-d'],
            'url' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'array'],
            'category_id.*' => ['exists:categories,id'],
        ]);

        $validatedData['slug'] = Str::slug($validatedData['title']);

        if ($request->hasFile('image')) {
            $antiga = $story->image;

            $validatedData['image'] = $this->storeImage($request->file('image'), $validatedData['date']);

            // A antiga só sai depois de a nova estar gravada, e nunca a
            // default.jpg, que é partilhada por todas as notícias sem imagem.
            $caminhoAntigo = public_path('stories/' . $antiga);

            if ($antiga && $antiga !== 'default.jpg' && File::exists($caminhoAntigo)) {
                File::delete($caminhoAntigo);
            }
        } else {
            $validatedData['image'] = $story->image;
        }

        if (isset($validatedData['category_id']) && is_array($validatedData['category_id'])) {
            $story->categories()->sync($validatedData['category_id']); //Atualizar categoria
        }

        $story->update($validatedData);
        return redirect('/stories/' . $story->slug);
    }

    public function destroy(Story $story)
    {
        $story->delete();
        return redirect('stories/');
    }

    /**
     * As imagens das notícias vivem em public/stories, em pastas ano/mês,
     * e a coluna image guarda o caminho a partir dali — é isso que o
     * Story::imageUrl() prefixa com /stories/.
     *
     * Antes gravava em public/images e guardava só o nome, pelo que a
     * imagem enviada pelo formulário dava sempre 404.
     */
    private function storeImage(UploadedFile $image, string $date): string
    {
        $pasta = Carbon::parse($date)->format('Y/m');
        $nome = time() . '.' . $image->getClientOriginalExtension();

        $image->move(public_path('stories/' . $pasta), $nome);

        return $pasta . '/' . $nome;
    }
}
