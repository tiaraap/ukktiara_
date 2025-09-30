<x-header />


<!-- SECTION BERITA -->
<div class="container">
    <div class="row mt-5">
        <div class="col-lg-12 text-center">
            <h2 class="eskul text-dark text-center">Berita SMKN 4 Tasikmalaya</h2><br>
            <h3></h3>
            <div class="row">
                  @foreach ($berita as $item)
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                {{-- gambar --}}
                                <img width="100%" src={{ $item->gambar }} alt="">
                            </div>
                            <div class="card-body">
                                {{-- judul --}}
                                <h4>{{ $item->judul }}</h4>
                                {{-- isi --}}
                                <a class="btn btn-outline-secondary" href={{ $item->isi }}>Baca Selengkapnya <i
                                        class="bi bi-arrow-right-circle"></i></a>
                            </div>
                        </div>
                    </div>
                  @endforeach
            </div>
        </div>
    </div>
</div>
<!-- TUTUP SECTION BERITA -->


<!-- SECTION FOOTER -->
<x-footer />
<!-- TUTUP SECTION FOOTER -->
</body>

</html>
