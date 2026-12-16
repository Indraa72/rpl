<div class="paging">
    <span>
        @if ($data->total() > 0)
            Menampilkan {{ $data->firstItem() }}–{{ $data->lastItem() }} dari {{ $data->total() }} data
        @else
            Tidak ada data
        @endif
    </span>
    {{ $data->links() }}
</div>
