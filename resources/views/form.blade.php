<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Astro v5.13.2">
    <title>İş Başvurusu</title>
    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/checkout/">
    <script src="https://getbootstrap.com//docs/5.3/assets/js/color-modes.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="apple-touch-icon" href="https://getbootstrap.com//docs/5.3/assets/img/favicons/apple-touch-icon.png"
          sizes="180x180">
    <link rel="icon" href="https://getbootstrap.com//docs/5.3/assets/img/favicons/favicon-32x32.png" sizes="32x32"
          type="image/png">
    <link rel="icon" href="https://getbootstrap.com//docs/5.3/assets/img/favicons/favicon-16x16.png" sizes="16x16"
          type="image/png">
    <link rel="manifest" href="https://getbootstrap.com//docs/5.3/assets/img/favicons/manifest.json">
    <link rel="mask-icon" href="https://getbootstrap.com//docs/5.3/assets/img/favicons/safari-pinned-tab.svg"
          color="#712cf9">
    <link rel="icon" href="https://getbootstrap.com//docs/5.3/assets/img/favicons/favicon.ico">
    <meta name="theme-color" content="#712cf9">
    <link href="checkout.css" rel="stylesheet">
    <style>.bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none
        }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem
            }
        }

        .b-example-divider {
            width: 100%;
            height: 3rem;
            background-color: #0000001a;
            border: solid rgba(0, 0, 0, .15);
            border-width: 1px 0;
            box-shadow: inset 0 .5em 1.5em #0000001a, inset 0 .125em .5em #00000026
        }

        .b-example-vr {
            flex-shrink: 0;
            width: 1.5rem;
            height: 100vh
        }

        .bi {
            vertical-align: -.125em;
            fill: currentColor
        }

        .nav-scroller {
            position: relative;
            z-index: 2;
            height: 2.75rem;
            overflow-y: hidden
        }

        .nav-scroller .nav {
            display: flex;
            flex-wrap: nowrap;
            padding-bottom: 1rem;
            margin-top: -1px;
            overflow-x: auto;
            text-align: center;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch
        }

        .btn-bd-primary {
            --bd-violet-bg: #712cf9;
            --bd-violet-rgb: 112.520718, 44.062154, 249.437846;
            --bs-btn-font-weight: 600;
            --bs-btn-color: var(--bs-white);
            --bs-btn-bg: var(--bd-violet-bg);
            --bs-btn-border-color: var(--bd-violet-bg);
            --bs-btn-hover-color: var(--bs-white);
            --bs-btn-hover-bg: #6528e0;
            --bs-btn-hover-border-color: #6528e0;
            --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
            --bs-btn-active-color: var(--bs-btn-hover-color);
            --bs-btn-active-bg: #5a23c8;
            --bs-btn-active-border-color: #5a23c8
        }

        .bd-mode-toggle {
            z-index: 1500
        }

        .bd-mode-toggle .bi {
            width: 1em;
            height: 1em
        }

        .bd-mode-toggle .dropdown-menu .active .bi {
            display: block !important
        }
    </style>
</head>
<body class="bg-body-tertiary">
<svg xmlns="http://www.w3.org/2000/svg" class="d-none">
    <symbol id="check2" viewBox="0 0 16 16">
        <path
            d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"></path>
    </symbol>
    <symbol id="circle-half" viewBox="0 0 16 16">
        <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"></path>
    </symbol>
    <symbol id="moon-stars-fill" viewBox="0 0 16 16">
        <path
            d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"></path>
        <path
            d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"></path>
    </symbol>
    <symbol id="sun-fill" viewBox="0 0 16 16">
        <path
            d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"></path>
    </symbol>
</svg>
<div class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle">
    <button class="btn btn-bd-primary py-2 dropdown-toggle d-flex align-items-center" id="bd-theme" type="button"
            aria-expanded="false" data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
        <svg class="bi my-1 theme-icon-active" aria-hidden="true">
            <use href="#circle-half"></use>
        </svg>
        <span class="visually-hidden" id="bd-theme-text">Toggle theme</span></button>
    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme-text">
        <li>
            <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light"
                    aria-pressed="false">
                <svg class="bi me-2 opacity-50" aria-hidden="true">
                    <use href="#sun-fill"></use>
                </svg>
                Light
                <svg class="bi ms-auto d-none" aria-hidden="true">
                    <use href="#check2"></use>
                </svg>
            </button>
        </li>
        <li>
            <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark"
                    aria-pressed="false">
                <svg class="bi me-2 opacity-50" aria-hidden="true">
                    <use href="#moon-stars-fill"></use>
                </svg>
                Dark
                <svg class="bi ms-auto d-none" aria-hidden="true">
                    <use href="#check2"></use>
                </svg>
            </button>
        </li>
        <li>
            <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto"
                    aria-pressed="true">
                <svg class="bi me-2 opacity-50" aria-hidden="true">
                    <use href="#circle-half"></use>
                </svg>
                Auto
                <svg class="bi ms-auto d-none" aria-hidden="true">
                    <use href="#check2"></use>
                </svg>
            </button>
        </li>
    </ul>
</div>
@if(session('success'))
    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>
@endif
<div class="container">
    <main>
        <div class="py-5 text-center"><img class="d-block mx-auto mb-4"
                                           src="{{ asset('image/images.png') }}"
                                           alt="" width="72" height="57">
            <h1 class="h2">İş Başvuru Formu</h1>
            </div>
        <div class="row g-5">
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                @csrf
                <div class="col-md-12"><h4 class="mb-3">Kişisel Bilgileriniz</h4>
                    <hr class="my-4">
                    <div class="row g-3">
                        <div class="col-sm-6"><label for="isim" class="form-label">Adınız <span
                                    class="text-body-secondary">(Zorunlu)</span></label>
                            <input type="text" id="isim" name="isim" class="form-control @error('isim') is-invalid @enderror"
                                   value="{{ old('isim') }}">
                            @error('isim')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6"><label for="soyisim" class="form-label">Soyadınız <span class="text-body-secondary">(Zorunlu)</span></label>
                            <input type="text" id="soyisim" name="soyisim"
                                   class="form-control @error('soyisim') is-invalid @enderror" value="{{ old('soyisim') }}">
                            @error('soyisim')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="e_posta" class="form-label">E-posta Adresiniz <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="email" id="e_posta" name="e_posta"
                               class="form-control @error('e_posta') is-invalid @enderror"
                               placeholder="email@example.com" value="{{ old('e_posta') }}">
                        @error('e_posta')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="adres" class="form-label">Adresiniz <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input id="adres" name="adres" class="form-control @error('adres') is-invalid @enderror"
                               value="{{ old('adres') }}"></input>
                        @error('adres')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="adres2" class="form-label">2.Adresiniz</label>
                        <input id="adres2" name="adres2" class="form-control"></input>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="dogumTarihi" class="form-label">Doğum Tarihiniz <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="date" id="dogumTarihi" name="dogumTarihi"
                               class="form-control @error('dogumTarihi') is-invalid @enderror"
                               value="{{ old('dogumTarihi') }}">
                        @error('dogumTarihi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="tcKimlik" class="form-label">T.C. Kimlik No <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="number" id="tcKimlik" name="tcKimlik"
                               class="form-control @error('tcKimlik') is-invalid @enderror"
                               value="{{ old('tcKimlik') }}" placeholder="11 haneli T.C kimlik no">
                        @error('tcKimlik')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="my-3">
                        <label class="form-label">Cinsiyetiniz <span class="text-body-secondary">(Zorunlu)</span></label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="cinsiyet" id="cinsiyet_k"
                                   value="K" {{ old('cinsiyet') == 'K' ? 'checked' : '' }}>
                            <label class="form-check-label" for="cinsiyet_k">Kadın</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="cinsiyet" id="cinsiyet_e"
                                   value="E" {{ old('cinsiyet') == 'E' ? 'checked' : '' }}>
                            <label class="form-check-label" for="cinsiyet_e">Erkek</label>
                        </div>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="medeniDurumu" class="form-label">Medeni Durumunuz <span class="text-body-secondary">(Zorunlu)</span></label>
                        <select id="medeniDurumu" name="medeniDurumu"
                                class="form-select @error('medeniDurumu') is-invalid @enderror">
                            <option value="">Seçiniz</option>
                            <option value="Bekar" {{ old('medeniDurumu') == 'Bekar' ? 'selected' : '' }}>Bekar</option>
                            <option value="Evli" {{ old('medeniDurumu') == 'Evli' ? 'selected' : '' }}>Evli</option>
                            <option value="Dul" {{ old('medeniDurumu') == 'Dul' ? 'selected' : '' }}>Dul</option>
                        </select>
                        @error('medeniDurumu')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="cocuk" class="form-label">Çocuk Sayısı</label>
                        <input type="number" id="cocuk" name="cocuk"
                               class="form-control @error('cocuk') is-invalid @enderror"
                               value="{{ old('cocuk') ?? 0 }}" min="0">
                        @error('cocuk')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="cepTel" class="form-label">Cep Telefonu <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="tel" id="cepTel" name="cepTel"
                               class="form-control @error('cepTel') is-invalid @enderror"
                               value="{{ old('cepTel') }}" placeholder="05xxxxxxxxx">
                        @error('cepTel')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="evTel" class="form-label">Ev Telefonu</label>
                        <input type="tel" id="evTel" name="evTel"
                               class="form-control @error('evTel') is-invalid @enderror"
                               value="{{ old('evTel') }}">
                        @error('evTel')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="askerlik" class="form-label">Askerlik Durumu <span class="text-body-secondary">(Zorunlu)</span></label>
                        <select id="askerlik" name="askerlik"
                                class="form-select @error('askerlik') is-invalid @enderror">
                            <option value="">Seçiniz</option>
                            <option value="Yapildi" {{ old('askerlik') == 'Yapildi' ? 'selected' : '' }}>
                                Yapıldı
                            </option>
                            <option value="Muaf" {{ old('askerlik') == 'Muaf' ? 'selected' : '' }}>Muaf</option>
                            <option value="Tecilli" {{ old('askerlik') == 'Tecilli' ? 'selected' : '' }}>
                                Tecilli
                            </option>
                        </select>
                        @error('askerlik')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="ehliyet" class="form-label">Ehliyet Tipi <span class="text-body-secondary">(A, B, C vb.)</span></label>
                        <input type="text" id="ehliyet" name="ehliyet"
                               class="form-control @error('ehliyet') is-invalid @enderror"
                               value="{{ old('ehliyet') }}" placeholder="Yok ise 'Yok' yazınız">
                        @error('ehliyet')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="col-md-12">
                        <label for="hobiler" class="form-label">Hobiler</label>
                        <input type="text" id="hobiler" name="hobiler" class="form-control" placeholder="Müzik, kodlama, spor..." value="{{ old('hobiler') }}">
                    </div>

                </div>
                <br><br><br><br>

                <div class="col-md-12"><h4 class="mb-3">Eğitim Bilgileriniz</h4>
                    <hr class="my-4">
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="universite" class="form-label">Üniversite <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="text" id="universite" name="universite" class="form-control @error('universite') is-invalid @enderror" value="{{ old('universite') }}">
                        @error('universite')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="universiteBolum" class="form-label">Program Adı <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="text" id="universiteBolum" name="universiteBolum" class="form-control @error('universiteBolum') is-invalid @enderror" value="{{ old('universiteBolum') }}">
                        @error('universiteBolum')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="gano" class="form-label">Not Ortalaması <span class="text-body-secondary">(4'lük sistem)</span></label>
                        <input type="number" step="0.01" id="gano" name="gano" class="form-control @error('gano') is-invalid @enderror" value="{{ old('gano') }}" min="1.0" max="4.0">
                        @error('gano')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="universiteMezuniyet" class="form-label">Mezuniyet Tarihi <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="date" id="universiteMezuniyet" name="universiteMezuniyet" class="form-control @error('universiteMezuniyet') is-invalid @enderror" value="{{ old('universiteMezuniyet') }}">
                        @error('universiteMezuniyet')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="lise" class="form-label">Lise Adı <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="text" id="lise" name="lise" class="form-control @error('lise') is-invalid @enderror" value="{{ old('lise') }}">
                        @error('lise')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="liseMezuniyet" class="form-label">Lise'den Mezuniyet Tarihi <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="date" id="liseMezuniyet" name="liseMezuniyet" class="form-control @error('liseMezuniyet') is-invalid @enderror" value="{{ old('liseMezuniyet') }}">
                        @error('liseMezuniyet')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="lise_ortalama" class="form-label">Lise Diploma Notu <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="number" step="0.1" id="lise_ortalama" name="lise_ortalama" class="form-control @error('lise_ortalama') is-invalid @enderror" value="{{ old('lise_ortalama') }}" min="0" max="100">
                        @error('lise_ortalama')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="yabanci_dil" class="form-label">İngilizce Dil Seviyesi <span class="text-body-secondary">(Zorunlu)</span></label>
                        <select id="yabanci_dil" name="yabanci_dil" class="form-select @error('yabanci_dil') is-invalid @enderror">
                            <option value="">Seçiniz</option>
                            <option value="A1" {{ old('yabanci_dil') == 'A1' ? 'selected' : '' }}>A1 - Başlangıç</option>
                            <option value="A2" {{ old('yabanci_dil') == 'A2' ? 'selected' : '' }}>A2 - Temel</option>
                            <option value="B1" {{ old('yabanci_dil') == 'B1' ? 'selected' : '' }}>B1 - Orta</option>
                            <option value="B2" {{ old('yabanci_dil') == 'B2' ? 'selected' : '' }}>B2 - Orta Üstü</option>
                            <option value="C1" {{ old('yabanci_dil') == 'C1' ? 'selected' : '' }}>C1 - İleri</option>
                            <option value="C2" {{ old('yabanci_dil') == 'C2' ? 'selected' : '' }}>C2 - Ana Dili Gibi</option>
                        </select>
                        @error('yabanci_dil')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>

                </div>

                <br>
                <br>
                <br>
                <br>

                <div class="col-md-12"><h4 class="mb-3">İş Tecrübesi ve Beklentiler</h4>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="pozisyon" class="form-label">Talep Edilen Pozisyon <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="text" id="pozisyon" name="pozisyon" class="form-control @error('pozisyon') is-invalid @enderror" value="{{ old('pozisyon') }}">
                        @error('pozisyon')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="sonPozisyon" class="form-label">Son Pozisyonunuz <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="text" id="sonPozisyon" name="sonPozisyon" class="form-control @error('sonPozisyon') is-invalid @enderror" value="{{ old('sonPozisyon') }}">
                        @error('sonPozisyon')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="sonSirket" class="form-label">Son Çalıştığınız Şirket İsmi <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="text" id="sonSirket" name="sonSirket" class="form-control @error('sonSirket') is-invalid @enderror" value="{{ old('sonSirket') }}">
                        @error('sonSirket')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="ayrilis_tarihi" class="form-label">İşten Ayrılış Tarihi</label>
                        <input type="date" id="ayrilis_tarihi" name="ayrilis_tarihi" class="form-control @error('ayrilis_tarihi') is-invalid @enderror" value="{{ old('ayrilis_tarihi') }}">
                        @error('ayrilis_tarihi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="ayrilis_nedeni" class="form-label">Ayrılış Nedeni</label>
                        <textarea id="ayrilis_nedeni" name="ayrilis_nedeni" class="form-control @error('ayrilis_nedeni') is-invalid @enderror" rows="1">{{ old('ayrilis_nedeni') }}</textarea>
                        @error('ayrilis_nedeni')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="ucret" class="form-label">Talep Edilen Aylık Ücret  <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input type="number" id="ucret" name="ucret" class="form-control @error('ucret') is-invalid @enderror" value="{{ old('ucret') }}" min="5000">
                        @error('ucret')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="deneyim_suresi" class="form-label">Toplam Deneyim Süresi <span
                                class="text-body-secondary">(Yıl)</span></label>
                        <input type="number" id="deneyim_suresi" name="deneyim_suresi" class="form-control" value="{{ old('deneyim_suresi') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="kariyer_hedefi" class="form-label">Kariyer Hedefiniz</label>
                        <textarea id="kariyer_hedefi" name="kariyer_hedefi" class="form-control @error('kariyer_hedefi') is-invalid @enderror" rows="1">{{ old('kariyer_hedefi') }}</textarea>
                        @error('kariyer_hedefi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label for="esneklik" class="form-label">Çalışma Esnekliği (1-10)</label>
                        <div class="d-flex align-items-center gap-2">
                            <input
                                type="range"
                                id="esneklik"
                                name="esneklik"
                                class="form-range flex-grow-1"
                                min="1"
                                max="10"
                                step="1"
                                value="{{ old('esneklik', 5) }}"
                                oninput="esneklik_output.value = esneklik.value"
                            >
                            <output id="esneklik_output">{{ old('esneklik', 5) }}</output>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="kisisel_site" class="form-label">Kişisel Web Sitesi</label>
                        <input type="url" id="kisisel_site" name="kisisel_site" class="form-control @error('kisisel_site') is-invalid @enderror" placeholder="https://ornek.com" value="{{ old('kisisel_site') }}">
                        @error('kisisel_site')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>


                    <h4 class="mt-5">Referans 1 <span class="text-body-secondary">(Zorunlu)</span></h4>
                    <div class="col-md-6">
                        <label for="referans1" class="form-label">Ad Soyad</label>
                        <input type="text" id="referans1" name="referans1" class="form-control @error('referans1') is-invalid @enderror" value="{{ old('referans1') }}">
                        @error('referans1')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="referans1_Tel" class="form-label">Telefon</label>
                        <input type="tel" id="referans1_Tel" name="referans1_Tel" class="form-control @error('referans1_Tel') is-invalid @enderror" value="{{ old('referans1_Tel') }}" placeholder="05xxxxxxxxx">
                        @error('referans1_Tel')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="referans1_unvan" class="form-label">Şirket/Ünvan</label>
                        <input type="text" id="referans1_unvan" name="referans1_unvan" class="form-control @error('referans1_unvan') is-invalid @enderror" value="{{ old('referans1_unvan') }}">
                        @error('referans1_unvan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <h4 class="mt-5">Referans 2</h4>
                    <div class="col-md-6">
                        <label for="referans2" class="form-label">Ad Soyad</label>
                        <input type="text" id="referans2" name="referans2" class="form-control @error('referans2') is-invalid @enderror" value="{{ old('referans2') }}">
                        @error('referans2')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="referans2_Tel" class="form-label">Telefon</label>
                        <input type="tel" id="referans2_Tel" name="referans2_Tel" class="form-control @error('referans2_Tel') is-invalid @enderror" value="{{ old('referans2_Tel') }}" placeholder="5xxxxxxxxx">
                        @error('referans2_Tel')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="referans2_unvan" class="form-label">Şirket/Ünvan</label>
                        <input type="text" id="referans2_unvan" name="referans2_unvan" class="form-control @error('referans2_unvan') is-invalid @enderror" value="{{ old('referans2_unvan') }}">
                        @error('referans2_unvan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mt-4">
                        <label for="cv" class="form-label">Özgeçmiş Dosyanız <span class="text-body-secondary">(PDF,DOCX)</span> <span class="text-body-secondary">(Zorunlu)</span></label>
                        <input class="form-control @error('cv') is-invalid @enderror" type="file" id="cv" name="cv">
                        @error('cv')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
                <hr class="my-4">
                <button class="w-100 btn btn-primary btn-lg" type="submit">Gönder</button>
            </form>
        </div>
    </main>
</div>
<footer class="my-5 pt-5 text-body-secondary text-center text-small"><p class="mb-1">&copy; 2017–2025 Company
        Name</p>
    <ul class="list-inline">
        <li class="list-inline-item"><a href="#">Privacy</a></li>
        <li class="list-inline-item"><a href="#">Terms</a></li>
        <li class="list-inline-item"><a href="#">Support</a></li>
    </ul>
</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
<script src="checkout.js" class="astro-vvvwv3sm"></script>
</body>
</html>
