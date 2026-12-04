@if(session('berhasil'))
    <div role="status" class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
        {{ session('berhasil') }}
    </div>
@endif

@if(session('pesan'))
    <div role="status" class="mb-5 rounded-lg border border-zinc-200 bg-white px-4 py-3 text-sm text-zinc-800">
        {{ session('pesan') }}
    </div>
@endif

@if($errors->any())
    <div role="alert" class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
        <p class="font-medium">Periksa isian berikut:</p>
        <ul class="mt-1 list-disc pl-5">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
