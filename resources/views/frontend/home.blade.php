<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Featured Products</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Basit, hızlı stiller için Tailwind CDN (opsiyonel) --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">
    <header class="max-w-5xl mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold">Öne Çıkan Ürünler</h1>
        <p class="text-sm text-gray-600">Filament panelinde is_featured ve is_active olanlar burada listelenir.</p>
    </header>

    <main class="max-w-5xl mx-auto px-4 pb-16">
        @if($products->isEmpty())
            <div class="bg-white border rounded-xl p-6 shadow-sm">
                <p>Şu an öne çıkan aktif ürün bulunmuyor.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <article class="bg-white border rounded-xl p-5 shadow-sm hover:shadow-md transition">
                        <h2 class="text-lg font-semibold">
                            {{ $product->name }}
                        </h2>

                        @if($product->category)
                            <p class="text-xs text-gray-500 mt-1">
                                Kategori: {{ $product->category->name }}
                            </p>
                        @endif

                        @if($product->description)
                            <p class="text-sm text-gray-700 mt-3 line-clamp-3">
                                {{ $product->description }}
                            </p>
                        @endif

                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-base font-bold">
                                ₺{{ number_format($product->price, 2, ',', '.') }}
                            </span>

                            {{-- İlgili kategori sayfasına link --}}
                            @if($product->category)
                                <a
                                    href="{{ route('categories.show', $product->category->slug) }}"
                                    class="text-sm text-blue-600 hover:underline"
                                >
                                    Kategoriye git →
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>
