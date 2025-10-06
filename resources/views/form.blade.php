@extends("layouts.app")

@section("content")
<form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data"
    class="max-w-xl mx-auto bg-gray-50 px-6 py-4 rounded-lg flex flex-col space-y-2">
    @csrf
    <h1 class="font-bold text-2xl">Daftar Beasiswa</h1>
    <hr class="my-2 border-b border-amber-500">

    <div class="flex flex-col lg:flex-row justify-between space-x-4 w-full">
        <div class="flex flex-col space-y-2 w-full lg:w-1/2">
            <label for="namaInput">Masukkan nama</label>
            <input type="text" name="nama" id="namaInput" class="rounded-md border border-black w-full px-2 py-1" required>
        </div>

        <div class="flex flex-col space-y-2 w-full lg:w-1/2">
            <label for="emailInput">Masukkan Email</label>
            <input type="email" name="email" id="emailInput" placeholder="your.email@example.com"
                class="rounded-md border border-black w-full px-2 py-1" required>
        </div>
    </div>

    <div class="flex flex-col space-y-2 w-full">
        <label for="nomorHpInput">Nomor HP</label>
        <input type="tel" name="nomor_hp" id="nomorHpInput" placeholder="+62 812-3456-7891"
            class="rounded-md border border-black w-full px-2 py-1" required>
    </div>

    <div class="flex flex-col space-y-2 w-full">
        <label for="semesterInput">Semester saat ini</label>
        <select name="semester" id="semesterInput" class="rounded-md border border-black w-full px-2 py-1" required>
            @for ($i = 1; $i <= 8; $i++)
                <option value="{{ $i }}">Semester {{ $i }}</option>
            @endfor
        </select>
    </div>

    <div class="flex flex-col space-y-2 w-full">
        <label for="ipkInput">IPK</label>
        <input type="text" name="ipk" id="ipkInput"
            class="rounded-md border border-black w-full px-2 py-1 disabled:bg-gray-300 disabled:border-gray-500"
            disabled>
    </div>

    <div class="flex flex-col space-y-2 w-full">
        <label for="beasiswaInput">Beasiswa pilihan</label>
        <select name="beasiswa_id" id="beasiswaInput" class="rounded-md border border-black w-full px-2 py-1" required>
            <option value="" selected disabled>-- Pilih Beasiswa --</option>
            @foreach ($beasiswas as $option)
                <option value="{{ $option->id }}">{{ $option->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col space-y-2 w-full">
        <label for="berkasInput">File berkas</label>
        <input type="file" name="berkas" id="berkasInput"
            class="rounded-md border border-black w-full px-2 py-1 cursor-pointer" required>
    </div>

    <div class="flex left-0">
        <button type="submit"
            class="bg-amber-500 text-white rounded-lg px-4 py-2 hover:scale-90 transition-all duration-200 cursor-pointer">
            Daftar!
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function randomDecimal(min, max) {
        return +(Math.random() * (max - min) + min).toFixed(2);
    }

    document.addEventListener("DOMContentLoaded", () => {
        const ipkInput = document.getElementById("ipkInput");
        ipkInput.value = randomDecimal(1, 4);
    })
</script>
@endpush
