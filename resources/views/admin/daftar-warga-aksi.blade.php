<div class="d-flex gap-2">
    {{-- Tombol Edit --}}
    <x-orchid-icon path="pencil" class="text-primary me-2"/>
    <a href="{{ route('platform.daftarwarga.edit', $warga->id) }}">Edit</a>

    {{-- Tombol Hapus --}}
    <form method="POST" action="{{ route('platform.daftarwarga.delete', $warga->id) }}"
          onsubmit="return confirm('Yakin ingin menghapus data ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-link text-danger p-0">
            <x-orchid-icon path="trash"/>
            Hapus
        </button>
    </form>
</div>
