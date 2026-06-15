@php $s = $seminar ?? null; @endphp
<div class="grid sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <label class="block text-sm font-medium mb-1">Judul</label>
        <input type="text" name="judul" value="{{ old('judul', $s->judul ?? '') }}" class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 @error('judul') border-red-400 @enderror">
        @error('judul')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="deskripsi" class="w-full min-h-[120px] rounded-lg border border-slate-200 px-4 py-3 text-base outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500">{{ old('deskripsi', $s->deskripsi ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Pembicara</label>
        <input type="text" name="pembicara" value="{{ old('pembicara', $s->pembicara ?? '') }}" class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 @error('pembicara') border-red-400 @enderror">
        @error('pembicara')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Lokasi</label>
        <input type="text" name="lokasi" value="{{ old('lokasi', $s->lokasi ?? '') }}" class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 @error('lokasi') border-red-400 @enderror">
        @error('lokasi')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Tanggal</label>
        <input type="date" name="tanggal" value="{{ old('tanggal', isset($s) ? $s->tanggal->format('Y-m-d') : '') }}" class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 @error('tanggal') border-red-400 @enderror">
        @error('tanggal')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Mulai</label>
            <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', isset($s) ? \Illuminate\Support\Carbon::parse($s->waktu_mulai)->format('H:i') : '') }}" class="w-full h-12 rounded-lg border border-slate-200 px-3 text-base outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 @error('waktu_mulai') border-red-400 @enderror">
            @error('waktu_mulai')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Selesai</label>
            <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', isset($s) ? \Illuminate\Support\Carbon::parse($s->waktu_selesai)->format('H:i') : '') }}" class="w-full h-12 rounded-lg border border-slate-200 px-3 text-base outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 @error('waktu_selesai') border-red-400 @enderror">
            @error('waktu_selesai')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Kuota</label>
        <input type="number" name="kuota" min="1" value="{{ old('kuota', $s->kuota ?? '') }}" class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 @error('kuota') border-red-400 @enderror">
        @error('kuota')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Harga (Rp, 0 = gratis)</label>
        <input type="number" name="harga" min="0" value="{{ old('harga', $s->harga ?? 0) }}" class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 @error('harga') border-red-400 @enderror">
        @error('harga')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Status</label>
        <select name="status" class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500">
            @foreach (['AKTIF','SELESAI','BATAL'] as $st)
                <option value="{{ $st }}" @selected(old('status', $s->status ?? 'AKTIF') === $st)>{{ $st }}</option>
            @endforeach
        </select>
    </div>
    <div class="sm:col-span-2">
        <label class="flex items-center gap-3 text-sm font-medium min-h-12">
            <input type="checkbox" name="bersertifikat" value="1" @checked(old('bersertifikat', $s->bersertifikat ?? false)) class="w-5 h-5 rounded">
            🏆 Seminar bersertifikat
        </label>
    </div>
</div>
