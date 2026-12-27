<?php
require_once __DIR__ . '/../startup/index.php';
$authService = $app['authService'];

// LOGIN
$loginGabim = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $fjalekalimi = $_POST['fjalekalimi'] ?? '';

    if ($authService->kycu($email, $fjalekalimi)) {
        header('Location: index.php');
        exit;
    } else {
        $loginGabim = 'Email ose fjalëkalim i pasaktë!';
    }
}

// LOGOUT
if (isset($_GET['logout'])) {
    $authService->shkycu();
    header('Location: index.php');
    exit;
}

// NËSE NUK ËSHTË I KYÇUR, SHFAQ LOGIN

if (!$authService->eshteKycur()) {
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduTrack | Kyçu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #eef2ff, #e0e7ff, #f8fafc);
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 550px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(30, 41, 90, 0.13);
        }

        .login-left {
            background: linear-gradient(145deg, #263b80, #4059a8);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .brand span {
            color: #a9c7ff;
        }

        .login-left h1 {
            font-size: 30px;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .login-left p {
            color: #dce5ff;
            line-height: 1.8;
            font-size: 15px;
        }

        .school-icon {
            font-size: 85px;
            margin-top: 35px;
        }

        .login-right {
            padding: 65px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            color: #1e293b;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 35px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dbe2ef;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #4059a8;
            box-shadow: 0 0 0 3px rgba(64, 89, 168, 0.12);
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #344b96;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #263b80;
            transform: translateY(-2px);
        }

        #mesazhi {
            color: #dc2626;
            font-size: 13px;
            margin-top: 15px;
            min-height: 18px;
        }

        .login-footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 35px;
        }

        @media (max-width: 700px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-left {
                padding: 35px;
            }

            .school-icon {
                display: none;
            }

            .login-right {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-left">
        <div class="brand">Edu<span>Track</span></div>

        <h1>Mirë se vini në EduTrack!</h1>

        <p>
            Platforma për menaxhimin dhe monitorimin
            e progresit të nxënësve në shkollat fillore.
            Një hapësirë e organizuar për shkollën,
            mësimdhënësit dhe prindërit.
        </p>

        <div class="school-icon">🎓</div>
    </div>

    <div class="login-right">

        <h2>Kyçuni në llogarinë tuaj</h2>

        <p class="subtitle">
            Shkruani të dhënat tuaja për të vazhduar.
        </p>

        <form id="loginForm" method="POST">

            <div class="form-group">
                <label for="email">Email adresa</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    placeholder="shembull@email.com"
                    required
                >
            </div>

            <div class="form-group">
                <label for="fjalekalimi">Fjalëkalimi</label>
                <input
                    type="password"
                    name="fjalekalimi"
                    id="fjalekalimi"
                    placeholder="Shkruani fjalëkalimin"
                    required
                >
            </div>

            <button type="submit" name="login">
                Kyçu në sistem →
            </button>

            <p id="mesazhi">
                <?= htmlspecialchars($loginGabim) ?>
            </p>

        </form>

        <div class="login-footer">
            EduTrack © 2026 | School Management System
        </div>

    </div>

</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(event) {
    const email = document.getElementById('email').value.trim();
    const fjalekalimi = document.getElementById('fjalekalimi').value;
    const mesazhi = document.getElementById('mesazhi');

    if (email === '' || fjalekalimi === '') {
        event.preventDefault();
        mesazhi.textContent = 'Plotësoni të gjitha fushat!';
    }
});
</script>

</body>
</html>
<?php
    exit;
}

$authService = $app['authService'];

// Procesimi i kyçjes
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_GET['page'] ?? '') === '/kycu') {

    $email = trim($_POST['email'] ?? '');
    $fjalekalimi = $_POST['fjalekalimi'] ?? '';

    if ($authService->kycu($email, $fjalekalimi)) {
        header('Location: index.php');
        exit;
    }

    header('Location: index.php?login=gabim');
    exit;
}

// Procesimi i shkyçjes
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_GET['page'] ?? '') === '/shkycu') {

    $authService->shkycu();

    header('Location: index.php');
    exit;
}

$isKycur = $authService->eshteKycur();
$perdoruesi = $authService->perdoruesiAktual();

// Faqja qe do te shfaqet
$view = $_GET['view'] ?? 'dashboard';

$faqet = [
    'dashboard' => 'Dashboard',
    'nxenesit' => 'Nxenesit dhe klasat',
    'notat' => 'Notat dhe progresi',
    'aktivitetet' => 'Aktivitetet',
    'njoftimet' => 'Njoftimet'
];

// Kontrollimi i faqes
if (!array_key_exists($view, $faqet)) {
    $view = 'dashboard';
}

// Regjistrimi i faqes kryesore
$router->register('GET', '/', function () use (
    $view,
    $faqet,
    $authService,
    $isKycur,
    $perdoruesi
) {
?>

<!DOCTYPE html>
<html lang="sq">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EduTrack - <?= htmlspecialchars($faqet[$view]) ?></title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">
            <h2>EduTrack</h2>
            <p>School Management</p>
        </div>

        <nav>

            <a href="?view=dashboard"
               class="<?= $view === 'dashboard' ? 'active' : '' ?>">
                🏠 Dashboard
            </a>

            <a href="?view=nxenesit"
               class="<?= $view === 'nxenesit' ? 'active' : '' ?>">
                👨‍🎓 Nxënësit dhe klasat
            </a>

            <a href="?view=notat"
               class="<?= $view === 'notat' ? 'active' : '' ?>">
                📚 Notat dhe progresi
            </a>

            <a href="?view=aktivitetet"
               class="<?= $view === 'aktivitetet' ? 'active' : '' ?>">
                📅 Aktivitetet
            </a>

            <a href="?view=njoftimet"
               class="<?= $view === 'njoftimet' ? 'active' : '' ?>">
                🔔 Njoftimet
            </a>

        </nav>

        <div class="sidebar-footer">
            Sistemi për menaxhimin dhe monitorimin shkollor.
        </div>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main-content">

    <div class="module-card">

    <?php if ($isKycur): ?>

        <p>
            Mirë se vini,
            <strong>
                <?= htmlspecialchars($perdoruesi['emri'] ?? '') ?>
                <?= htmlspecialchars($perdoruesi['mbiemri'] ?? '') ?>
            </strong>
        </p>

        <p>
            Roli: <?= htmlspecialchars($perdoruesi['roli'] ?? '') ?>
        </p>

        <form method="POST" action="?page=/shkycu">
            <button type="submit">Dil / Shkyçu</button>
        </form>

    <?php else: ?>

        <h2>Kyçu në EduTrack</h2>

        <?php if (isset($_GET['login']) && $_GET['login'] === 'gabim'): ?>
            <p style="color: red;">
                Email ose fjalëkalimi është gabim.
            </p>
        <?php endif; ?>

        <form method="POST" action="?page=/kycu">

            <label>Email</label>
            <input
                type="email"
                name="email"
                placeholder="Shkruani email-in"
                required
            >

            <label>Fjalëkalimi</label>
            <input
                type="password"
                name="fjalekalimi"
                placeholder="Shkruani fjalëkalimin"
                required
            >

            <button type="submit">Kyçu</button>

        </form>

    <?php endif; ?>

</div>


        <!-- DASHBOARD -->

        <?php if ($view === 'dashboard'): ?>

            <section class="dashboard-hero">

                <span class="hero-label">
                    MIRË SE ERDHËT NË EDUTRACK
                </span>

                <h1>Mirë se vini në EduTrack! 👋</h1>

                <p>
                    Një platformë për menaxhimin dhe monitorimin
                    e progresit të nxënësve në shkollat fillore.
                    EduTrack lehtëson organizimin e të dhënave,
                    përcjelljen e rezultateve dhe komunikimin
                    ndërmjet shkollës dhe prindërve.
                </p>

                <div class="hero-sticker">🎓</div>

            </section>


            <section class="dashboard-section">

                <h2>Çfarë ofron EduTrack?</h2>

                <p class="dashboard-description">
                    Sistemi përbëhet nga katër pjesë kryesore
                    që ndihmojnë në organizimin e punës shkollore.
                </p>

                <div class="features-grid">

                    <a href="?view=nxenesit" class="feature-card">

                        <div class="feature-icon">👨‍🎓</div>

                        <div>
                            <h3>Nxënësit dhe klasat</h3>

                            <p>
                                Menaxhimi i nxënësve, klasave dhe
                                lidhjeve ndërmjet prindërve dhe nxënësve.
                            </p>
                        </div>

                    </a>


                    <a href="?view=notat" class="feature-card">

                        <div class="feature-icon">📚</div>

                        <div>
                            <h3>Notat dhe progresi</h3>

                            <p>
                                Regjistrimi i notave dhe monitorimi
                                i rezultateve dhe progresit të nxënësve.
                            </p>
                        </div>

                    </a>


                    <a href="?view=aktivitetet" class="feature-card">

                        <div class="feature-icon">📅</div>

                        <div>
                            <h3>Aktivitetet</h3>

                            <p>
                                Organizimi dhe publikimi i
                                aktiviteteve shkollore për klasat.
                            </p>
                        </div>

                    </a>


                    <a href="?view=njoftimet" class="feature-card">

                        <div class="feature-icon">🔔</div>

                        <div>
                            <h3>Njoftimet</h3>

                            <p>
                                Komunikimi dhe shpërndarja e
                                informacioneve ndërmjet shkollës dhe prindërve.
                            </p>
                        </div>

                    </a>

                </div>

            </section>


            <div class="purpose-box">

                <div class="purpose-icon">🤝</div>

                <div>
                    <h3>Qëllimi i EduTrack</h3>

                    <p>
                        Të krijojë një mënyrë më të lehtë dhe më të
                        organizuar për menaxhimin e të dhënave shkollore,
                        përcjelljen e progresit dhe bashkëpunimin
                        ndërmjet mësimdhënësve dhe prindërve.
                    </p>
                </div>

            </div>



        <!-- NXENESIT DHE KLASAT -->

        <?php elseif ($view === 'nxenesit'): ?>

            <div class="module-intro">

                <h1>👨‍🎓 Nxënësit dhe klasat</h1>

                <p>
                    Menaxhimi dhe organizimi i nxënësve
                    sipas klasave të shkollës.
                </p>

            </div>


            <div class="module-card">

                <div class="module-icon">🏫</div>

                <h3>Lista e nxënësve</h3>

                <p class="card-description">
                    Shkruani ID-në e klasës për të shfaqur
                    nxënësit që i përkasin asaj klase.
                </p>

                <form id="formaNxenesve" method="GET">

    <input
        type="hidden"
        name="page"
        value="/nxenes/listo"
    >

    <label>ID e klasës</label>

    <input
        type="number"
        name="klasa_id"
        placeholder="P.sh. 1"
        min="1"
        required
    >

    <button type="submit">
        Shfaq nxënësit
    </button>

</form>

<div id="rezultatiNxenesve"></div>


        <!-- NOTAT DHE PROGRESI -->

        <?php elseif ($view === 'notat'): ?>

            <div class="module-intro">

                <h1>📚 Notat dhe progresi</h1>

                <p>
                    Regjistrimi dhe korrigjimi i notave
                    për monitorimin e rezultateve të nxënësve.
                </p>

            </div>


            <div class="cards-grid">


                <!-- REGJISTRIMI I NOTES -->

                <div class="module-card">

                    <div class="module-icon">✏️</div>

                    <h3>Regjistro notë</h3>

                    <p class="card-description">
                        Plotësoni të dhënat për të regjistruar
                        një notë të re për nxënësin.
                    </p>

                    <form method="POST" action="?page=/nota/krijo">

                        <label>ID e nxënësit</label>

                        <input
                            type="number"
                            name="nxenesi_id"
                            placeholder="ID e nxënësit"
                            min="1"
                            required
                        >

                        <label>Lënda</label>

                        <input
                            type="text"
                            name="lenda"
                            placeholder="Shkruani lëndën"
                            required
                        >

                        <label>Nota (1-5)</label>

                        <input
                            type="number"
                            name="vlera"
                            min="1"
                            max="5"
                            placeholder="Shkruani notën"
                            required
                        >

                        <button type="submit">
                            Regjistro notën
                        </button>

                    </form>

                </div>


                <!-- KORRIGJIMI I NOTES -->

                <div class="module-card">

                    <div class="module-icon">📝</div>

                    <h3>Korrigjo notën</h3>

                    <p class="card-description">
                        Përditësoni vlerën e një note
                        ekzistuese të nxënësit.
                    </p>

                    <form method="POST" action="?page=/nota/korrigjo">

                        <label>ID e notës</label>

                        <input
                            type="number"
                            name="nota_id"
                            placeholder="ID e notës"
                            min="1"
                            required
                        >

                        <label>Nota e re (1-5)</label>

                        <input
                            type="number"
                            name="vlera"
                            min="1"
                            max="5"
                            placeholder="Shkruani notën e re"
                            required
                        >

                        <button type="submit">
                            Korrigjo notën
                        </button>

                    </form>

                </div>

            </div>



        <!-- AKTIVITETET -->

        <?php elseif ($view === 'aktivitetet'): ?>

            <div class="module-intro">

                <h1>📅 Aktivitetet shkollore</h1>

                <p>
                    Organizimi dhe publikimi i aktiviteteve
                    shkollore për nxënësit dhe klasat.
                </p>

            </div>


            <div class="module-card">

                <div class="module-icon">🎨</div>

                <h3>Publiko aktivitet</h3>

                <p class="card-description">
                    Plotësoni të dhënat për të publikuar
                    një aktivitet të ri shkollor.
                </p>

                <form method="POST" action="?page=/aktivitet/krijo">

                    <label>ID e klasës</label>

                    <input
                        type="number"
                        name="klasa_id"
                        placeholder="ID e klasës"
                        min="1"
                        required
                    >

                    <label>Data</label>

                    <input
                        type="date"
                        name="data"
                        required
                    >

                    <label>Tema</label>

                    <input
                        type="text"
                        name="tema"
                        placeholder="Tema e aktivitetit"
                        required
                    >

                    <label>Përshkrimi</label>

                    <textarea
                        name="pershkrimi"
                        placeholder="Shkruani përshkrimin e aktivitetit"
                    ></textarea>

                    <button type="submit">
                        Publiko aktivitetin
                    </button>

                </form>

            </div>



        <!-- NJOFTIMET -->

        <?php elseif ($view === 'njoftimet'): ?>

            <div class="module-intro">

                <h1>🔔 Njoftimet</h1>

                <p>
                    Komunikimi dhe shpërndarja e informacioneve
                    ndërmjet shkollës dhe prindërve.
                </p>

            </div>


            <div class="module-card">

                <div class="module-icon">📩</div>

                <h3>Dërgo njoftim</h3>

                <p class="card-description">
                    Plotësoni të dhënat për të krijuar
                    një njoftim të ri.
                </p>

                <form method="POST" action="?page=/njoftim/krijo">

                    <label>ID e autorit</label>

                    <input
                        type="number"
                        name="autori_id"
                        placeholder="ID e autorit"
                        min="1"
                        required
                    >

                    <label>Titulli</label>

                    <input
                        type="text"
                        name="titulli"
                        placeholder="Titulli i njoftimit"
                        required
                    >

                    <label>Përmbajtja</label>

                    <textarea
                        name="permbajtja"
                        placeholder="Shkruani përmbajtjen e njoftimit"
                        required
                    ></textarea>

                    <button type="submit">
                        Dërgo njoftimin
                    </button>

                </form>

            </div>


        <?php endif; ?>


        <!-- FOOTER -->

        <footer class="page-footer">
            EduTrack © 2026
        </footer>

    </main>
    
<script>
document.getElementById('formaNxenesve')?.addEventListener('submit', async function(event) {
    event.preventDefault();

    const forma = this;
    const rezultati = document.getElementById('rezultatiNxenesve');

    const parametrat = new URLSearchParams(new FormData(forma));

    rezultati.textContent = 'Duke ngarkuar nxënësit...';

    try {
        const pergjigjja = await fetch('?' + parametrat.toString());
        const teksti = await pergjigjja.text();
console.log('Përgjigjja e serverit:', teksti);
const teDhenat = JSON.parse(teksti);

        rezultati.innerHTML = '';

        if (!teDhenat.nxenesit || teDhenat.nxenesit.length === 0) {
            rezultati.textContent = 'Nuk u gjetën nxënës në këtë klasë.';
            return;
        }

        const tabela = document.createElement('table');
        const rreshtiKokes = tabela.insertRow();

        ['ID', 'Emri', 'Mbiemri', 'Klasa'].forEach(titulli => {
            const qeliza = document.createElement('th');
            qeliza.textContent = titulli;
            rreshtiKokes.appendChild(qeliza);
        });

        teDhenat.nxenesit.forEach(nxenesi => {
            const rreshti = tabela.insertRow();

            [nxenesi.id, nxenesi.emri, nxenesi.mbiemri, nxenesi.klasa]
                .forEach(vlera => {
                    const qeliza = rreshti.insertCell();
                    qeliza.textContent = vlera ?? '';
                });
        });

        rezultati.appendChild(tabela);

    } catch (gabimi) {
        rezultati.textContent = 'Ndodhi një gabim gjatë ngarkimit të nxënësve.';
    }
});
</script>

<script src="js/FormValidator.js"></script>

<script>
document.querySelectorAll(
    'form[action*="/nota/"], form[action*="/aktivitet/"], form[action*="/njoftim/"]'
).forEach(forma => {

    forma.addEventListener('submit', async function(event) {
        event.preventDefault();

        let rezultati = forma.nextElementSibling;

        if (!rezultati || !rezultati.classList.contains('rezultat-veprimi')) {
            rezultati = document.createElement('div');
            rezultati.className = 'rezultat-veprimi';
            forma.insertAdjacentElement('afterend', rezultati);
        }

        rezultati.textContent = 'Duke procesuar...';

        try {
            const pergjigjja = await fetch(forma.action, {
                method: 'POST',
                body: new FormData(forma),
                headers: {'Accept': 'application/json'}
            });

            const teDhenat = await pergjigjja.json();

            rezultati.textContent = teDhenat.mesazhi || 'Veprimi përfundoi.';
            rezultati.style.color = pergjigjja.ok ? '#15803d' : '#dc2626';

            if (pergjigjja.ok && teDhenat.mesazhi) {
                forma.reset();
            }

        } catch (gabimi) {
            rezultati.textContent = 'Ndodhi një gabim gjatë komunikimit me serverin.';
            rezultati.style.color = '#dc2626';
        }
    });
});
</script>

</body>
</html>

<?php
});

// Dergo kerkesen te Router
$metoda = $_SERVER['REQUEST_METHOD'];
$rruga = $_GET['page'] ?? '/';

$router->dispatch($metoda, $rruga);
