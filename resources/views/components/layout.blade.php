<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>presto-phone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

<body>
    <!-- prima navbar -->
    <header>
        <nav class="navbar navbar-expand-lg text-dark mt-2 ms-5 gap-2">
            <div class="d-flex sx">
                <p class="nav-link"><i class="bi bi-telephone-fill"></i>02 83623326 | </p>
                <p class="nav-link gap-2"><i class="bi bi-envelope-fill"></i>info@phoneclick.it | </p>
                <a class="nav-link mb-3" href="https://www.phoneclick.it/contatti.asp"> Contattaci</a>
            </div>
            <div class="d-flex me-5">
                <a class="nav-link  mb-3" href="https://www.phoneclick.it/dati.asp">Login |</a>
                <a class="nav-link  mb-3" href="https://www.phoneclick.it/registrazione.asp">registrazione</a>
            </div>

        </nav>
    </header>
    <!-- seconda navbar -->
    <section>
        <nav class="navbar navbar-expand-lg and-bg-navbar sticky-top ">
            <div class="container-fluid">
                <img class="navbar-brand ms-5" src="logo.png" href="https://www.phoneclick.it/index.asp">
                <form class="d-flex col-4 justifly-content-center ricerca" id="cerca_prodotto" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <i class="bi bi-hand-thumbs-up ms-4"></i>
                <div class="d-flex row ">
                    <p class="mb-1 mt-2">Acquisti sicuri</p>
                    <p class="secondanav">anche in rete</p>
                </div>
                <i class="bi bi-truck-front"></i>
                <div class="d-flex row">
                    <p class="mb-1 mt-2">Acquisti sicuri</p>
                    <p class="secondanav">anche in rete</p>
                </div>
            </div>
        </nav>

        <!-- terza navbar -->
        <article>
            <nav class="navbar navbar-expand-lg bg-body-secondary">
                <div class="container-fluid">
                    <a class="navbar-brand navhome secondanav terzanav" href="#">HOME</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-5 gap-4">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#"
                                    id="prodotti">PRODOTTI</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="#" id="novità">NOVITA</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="#" id="lowcost">LOW COST</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="#" id="venduti">I PIù VENDUTI</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="#" id="assicurazione">ASSICURAZIONE
                                    PHONECLICK</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="#" id="altro">ALTRO</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="spostacarrello d-flex gap-1">
                    <p class="navcarrello">Carrello</p>
                    <i class="bi bi-cart-fill ingrandimento" id="carrello"></i>
                </div>
            </nav>
        </article>
        {{ $slot }}
</body>

</html>
