
@extends('layout.user')

@section('content')

    <!-- START HOME -->
    <section class="py-5" style="background: linear-gradient(135deg, #F5BFD5, #D5C4F2, #BBDCF5);">
        <div class="container py-5">
            <div class="row align-items-center">

                <div class="col-lg-6 col-md-12">
                    <div class="py-4">
                        <p style="color: #875477; font-weight: 700; letter-spacing: 3px;">
                            WELCOME TO BLOOME
                        </p>

                        <h1 class="display-4 fw-bold" style="color: #49364D;">
                            Make Every Moment
                            <span style="color: #A94F82;">Bloom Beautifully</span>
                        </h1>

                        <p class="lead mt-3" style="color: #66546B;">
                            Temukan rangkaian bunga cantik untuk
                            menemani setiap momen spesial dalam hidupmu.
                        </p>

                        <a href="{{ url('/katalog-buku') }}"
                           class="btn mt-3 px-4 py-3 text-white"
                           style="background-color: #B875A0; border-radius: 30px;">
                            Explore Our Flowers
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <div class="p-5 rounded-5 shadow-sm"
                     style="background: rgba(255,255,255,0.65);
                    min-height: 380px;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    align-items: center;
                    border: 2px solid rgba(255,255,255,0.8);">

                <div style="font-size: clamp(120px, 15vw, 190px);
                    line-height: 1.3;">
                💐
                 </div>

                 <h3 class="fw-bold mt-3" style="color: #49364D;">
                    Flowers Made With Love
                </h3>

                <p class="mb-0" style="color: #66546B;">
                    Beautiful flowers, beautiful feelings.
                </p>

    </div>
</div>
            </div>
        </div>
    </section>
    <!-- END HOME -->

    <!-- START FEATURES -->
    <section class="py-5" style="background-color: #FFFDFB;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="color: #49364D;">Why Choose Bloome?</h2>
                <p style="color: #806B73;">
                    Kami hadir untuk membuat setiap momen lebih istimewa.
                </p>
            </div>

            <div class="row text-center">

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-4 h-100 rounded-4" style="background-color: #F8DCEB;">
                        <h2>🌸</h2>
                        <h5>Beautiful Flowers</h5>
                        <p>Beragam pilihan bunga yang cantik.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-4 h-100 rounded-4" style="background-color: #E5DDF8;">
                        <h2>💐</h2>
                        <h5>Lovely Bouquets</h5>
                        <p>Rangkaian bunga untuk berbagai momen.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-4 h-100 rounded-4" style="background-color: #DCEBFA;">
                        <h2>🛒</h2>
                        <h5>Easy Ordering</h5>
                        <p>Pesan bunga dengan mudah melalui website.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-4 h-100 rounded-4" style="background-color: #FFF0C9;">
                        <h2>🚚</h2>
                        <h5>Cash on Delivery</h5>
                        <p>Bayar pesanan ketika bunga diterima.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- END FEATURES -->

    <!-- START EXTRA FEATURE -->
    <section class="py-4" style="background-color: #DFF0E2;">
        <div class="container text-center py-3">
            <h3 style="color: #456B50;">Every Flower Tells a Story 🌷</h3>
            <p style="color: #55745D;">
                Share happiness and love through beautiful flowers.
            </p>
        </div>
    </section>
    <!-- END EXTRA FEATURE -->

@endsection
