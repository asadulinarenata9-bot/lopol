<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ремонт телефонов в Улан-Удэ — Доктор Гаджет</title>

  <!-- Bootstrap 5 + иконки -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    html { scroll-behavior: smooth; }
    :root { --header-h: 76px; }
    section[id] { scroll-margin-top: var(--header-h); }

    /* Плавающая кнопка звонка: только на телефонах */
    .mobile-call-bar { display: none; }
    @media (max-width: 991px) {
      .mobile-call-bar {
        display: block;
        position: fixed;
        bottom: 0; left: 0; right: 0;
        z-index: 1030;
        padding: 10px 16px calc(10px + env(safe-area-inset-bottom));
        background: rgba(255, 255, 255, .95);
        border-top: 1px solid #dee2e6;
      }
      /* Отступ снизу, чтобы подвал не прятался за кнопкой */
      body { padding-bottom: 74px; }
    }

    /* Рамки FAQ */
    details.faq-item {
      border: 1px solid #dee2e6;
      border-radius: 1rem;
      padding: 1rem 1.25rem;
      background: #fff;
    }
    details.faq-item summary {
      font-weight: 600;
      cursor: pointer;
      list-style: none;
    }
    details.faq-item summary::before {
      content: "＋ ";
      color: #0d6efd;
      font-weight: 700;
    }
    details.faq-item[open] summary::before { content: "− "; }
    details.faq-item p { margin: .75rem 0 0; }

    /* Модалка входа / регистрации */
    #authModal .nav-pills .nav-link { border-radius: 50rem; padding: .5rem 1.5rem; }
    #authModal .nav-pills .nav-link.active { background: #0d6efd; }

    /* Бургер-меню */
    .burger-btn { --bs-border-width: 0; }
    .burger-btn .navbar-toggler-icon {
      width: 1.75em; height: 1.75em;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23212529' stroke-width='2' stroke-linecap='round'%3e%3cpath d='M4 6h16M4 12h16M4 18h16'/%3e%3c/svg%3e");
    }
    #appMenu .nav-link {
      font-weight: 600;
      padding: .65rem 1rem;
      border-radius: .75rem;
    }
    #appMenu .nav-link:hover { background: #f1f3f5; }
  </style>
</head>
<body>

  <!-- ================= ШАПКА: ЛОГО + БУРГЕР ================= -->
  <nav class="navbar bg-white border-bottom sticky-top">
    <div class="container d-flex align-items-center">

      <a class="navbar-brand d-flex align-items-center text-decoration-none me-auto" href="index.php">
        <img src="logo.jpg" alt="Доктор Гаджет" width="44" height="44" class="rounded-circle">
        <span class="fs-4 fw-bold text-dark ms-2">Доктор Гаджет<span class="text-warning">.ru</span></span>
      </a>

      <button class="navbar-toggler burger-btn" type="button"
              data-bs-toggle="offcanvas" data-bs-target="#appMenu"
              aria-controls="appMenu" aria-label="Открыть меню">
        <span class="navbar-toggler-icon"></span>
      </button>

    </div>
  </nav>

  <!-- ================= ВЫЕЗЖАЮЩЕЕ МЕНЮ (ВСЕ ФУНКЦИИ) ================= -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="appMenu" aria-labelledby="appMenuLabel" style="width: 320px;">
    <div class="offcanvas-header pb-2">
      <div class="d-flex align-items-center" id="appMenuLabel">
        <img src="logo.jpg" alt="Доктор Гаджет" width="40" height="40" class="rounded-circle me-2">
        <span class="fs-5 fw-bold text-dark">Доктор Гаджет<span class="text-warning">.ru</span></span>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Закрыть"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column">

      <!-- Разделы сайта -->
      <ul class="nav nav-pills flex-column gap-1 mb-4">
        <li class="nav-item"><a class="nav-link text-dark" href="#services">Что чиним</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#calculator">Рассчитать цену</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#prices">Цены</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#about">О компании</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#reviews">Отзывы</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#faq">Частые вопросы</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#request">Оставить заявку</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#contacts">Контакты и адрес</a></li>
      </ul>

      <div class="mt-auto">
        <!-- Вход / регистрация -->
        <button class="btn btn-outline-dark w-100 rounded-pill mb-2"
                data-bs-toggle="modal" data-bs-target="#authModal" id="menuAuthBtn">
          <i class="bi bi-person me-1"></i>Войти / Регистрация
        </button>

        <!-- Звонок -->
        <a href="tel:+79146311010" class="btn btn-dark w-100 rounded-pill mb-4">
          <i class="bi bi-telephone me-1"></i>+7 (914) 610-10-10
        </a>

        <!-- Краткая справка -->
        <div class="bg-light rounded-4 p-3 small text-dark">
          <div class="mb-1"><i class="bi bi-clock text-primary me-1"></i>Ежедневно с 10:00 до 19:00</div>
          <div class="mb-0"><i class="bi bi-geo-alt text-primary me-1"></i>г. Улан-Удэ, Крестьянский рынок, павильон №10</div>
        </div>
      </div>

    </div>
  </div>

  <!-- ================= ГЛАВНЫЙ ЭКРАН ================= -->
  <section class="bg-white py-5">
    <div class="container">

      <h1 class="display-3 fw-bold text-dark mb-3">Ремонт телефонов в&nbsp;Улан-Удэ</h1>
      <p class="fs-5 text-dark mb-5">
        Разбит экран, села батарея, не заряжается? Диагностика бесплатная,
        ремонт при&nbsp;вас — от&nbsp;20&nbsp;минут.
      </p>

      <div class="d-flex flex-wrap gap-3 mb-5">
        <a href="#request" class="btn btn-primary btn-lg">
          <i class="bi bi-chat-dots me-2"></i>Оставить заявку
        </a>
        <a href="#calculator" class="btn btn-dark btn-lg">
          <i class="bi bi-calculator me-2"></i>Рассчитать цену
        </a>
      </div>

      <!-- Рейтинги (подставьте свои реальные цифры) -->
      <div class="d-flex flex-wrap gap-3">
        <div class="bg-light rounded-4 px-4 py-3 d-flex align-items-center gap-3">
          <i class="bi bi-star-fill text-warning fs-3"></i>
          <div>
            <div class="fw-bold text-dark">4.9 <span class="text-warning">★★★★★</span></div>
            <span class="small text-dark opacity-75">отзывы в Яндекс Картах</span>
          </div>
        </div>
        <div class="bg-light rounded-4 px-4 py-3 d-flex align-items-center gap-3">
          <i class="bi bi-star-fill text-warning fs-3"></i>
          <div>
            <div class="fw-bold text-dark">5.0 <span class="text-warning">★★★★★</span></div>
            <span class="small text-dark opacity-75">отзывы в 2ГИС</span>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= ЧТО ЧИНИМ (якорь #services) ================= -->
  <section id="services" class="py-5">
    <div class="container">

      <h2 class="fw-bold text-dark text-center mb-2">Что чиним</h2>
      <p class="text-dark opacity-75 text-center mb-5">Телефоны, ноутбуки, планшеты и&nbsp;ещё куча всего. Если сомневаетесь — позвоните, скажем честно.</p>

      <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3">
        <div class="col">
          <div class="bg-light rounded-4 p-3 text-center h-100">
            <i class="bi bi-phone fs-2 text-primary"></i>
            <div class="fw-semibold text-dark mt-2">Телефоны</div>
          </div>
        </div>
        <div class="col">
          <div class="bg-light rounded-4 p-3 text-center h-100">
            <i class="bi bi-laptop fs-2 text-primary"></i>
            <div class="fw-semibold text-dark mt-2">Ноутбуки</div>
          </div>
        </div>
        <div class="col">
          <div class="bg-light rounded-4 p-3 text-center h-100">
            <i class="bi bi-tablet fs-2 text-primary"></i>
            <div class="fw-semibold text-dark mt-2">Планшеты</div>
          </div>
        </div>
        <div class="col">
          <div class="bg-light rounded-4 p-3 text-center h-100">
            <i class="bi bi-headphones fs-2 text-primary"></i>
            <div class="fw-semibold text-dark mt-2">Наушники</div>
          </div>
        </div>
        <div class="col">
          <div class="bg-light rounded-4 p-3 text-center h-100">
            <i class="bi bi-smartwatch fs-2 text-primary"></i>
            <div class="fw-semibold text-dark mt-2">Часы</div>
          </div>
        </div>
        <div class="col">
          <div class="bg-light rounded-4 p-3 text-center h-100">
            <i class="bi bi-joystick fs-2 text-primary"></i>
            <div class="fw-semibold text-dark mt-2">Приставки</div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= О КОМПАНИИ (якорь #about) ================= -->
  <section id="about" class="py-5 bg-light">
    <div class="container">

      <h2 class="fw-bold text-dark mb-5">
        Доктор Гаджет — <span class="text-primary">сервис по ремонту смартфонов и ноутбуков</span> в&nbsp;Улан-Удэ
      </h2>

      <!-- Показатели -->
      <div class="row justify-content-center mb-5">
        <div class="col-lg-8 text-center">
          <div class="row row-cols-3 g-3">
            <div class="col">
              <div class="bg-white rounded-4 py-3">
                <div class="fw-bold text-primary fs-3">10 000+</div>
                <div class="small text-dark opacity-75">ремонтов</div>
              </div>
            </div>
            <div class="col">
              <div class="bg-white rounded-4 py-3">
                <div class="fw-bold text-primary fs-3">с 2018</div>
                <div class="small text-dark opacity-75">года в ремонте</div>
              </div>
            </div>
            <div class="col">
              <div class="bg-white rounded-4 py-3">
                <div class="fw-bold text-primary fs-3">5.0</div>
                <div class="small text-dark opacity-75">рейтинг на картах</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row justify-content-center align-items-center g-4">
        <!-- Фото мастерской: положите файл рядом со страницей -->
        <div class="col-lg-4 text-center">
          <img src="1.webp" alt="Игорь — мастер сервисного центра Доктор Гаджет"
               class="img-fluid rounded-4 shadow-sm" style="max-height: 380px;">
        </div>

        <div class="col-lg-7">
          <h3 class="h4 fw-bold text-dark mb-3">
            <i class="bi bi-wrench-adjustable text-primary me-2"></i>Как всё началось
          </h3>
          <p class="fs-5 text-dark">
            Меня зовут Игорь, и я ремонтирую телефоны с 2018 года. Всё началось с моего
            собственного телефона: экран разбился, а в официальном сервисе назвали цену,
            равную половине нового смартфона. Я разобрал его сам, по видео с YouTube,
            заказал деталь — и собрал обратно. Он заработал. С тех пор я понял:
            ремонт — это не магия, а навык, и хочу, чтобы качественный ремонт был
            доступен каждому.
          </p>

          <h3 class="h4 fw-bold text-dark mt-4 mb-3">
            <i class="bi bi-patch-check text-primary me-2"></i>Почему нам доверяют
          </h3>
          <p class="fs-5 text-dark">
            Слово «Доктор» появилось не случайно: как врач, мы сначала ставим диагноз —
            бесплатно и честно, — а потом уже предлагаем лечение. Если ремонт нецелесообразен,
            скажем прямо: иногда проще купить новое устройство. До начала работ вы знаете цену
            и сроки. Нам важнее доверие, чем разовая прибыль.
          </p>

          <div class="mt-4">
            <a href="#request" class="btn btn-primary btn-lg px-4">
              <i class="bi bi-calendar-check me-2"></i>Записаться на диагностику
            </a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= КАЛЬКУЛЯТОР ЦЕНЫ (якорь #calculator) ================= -->
  <section id="calculator" class="py-5">
    <div class="container">

      <h2 class="fw-bold text-dark text-center mb-2">Сколько стоит ремонт</h2>
      <p class="text-dark opacity-75 text-center mb-4">Выберите модель и&nbsp;поломку — покажем примерную цену. Точную назовём после осмотра, она может отличаться.</p>

      <div class="row justify-content-center">
        <div class="col-lg-6">
          <div class="bg-light rounded-4 p-4 p-lg-5">

            <label class="fw-semibold text-dark mb-2 d-block" for="calcModel">Модель</label>
            <select id="calcModel" class="form-select form-select-lg mb-4">
              <option value="iphone">iPhone</option>
              <option value="samsung">Samsung</option>
              <option value="xiaomi">Xiaomi / Redmi</option>
              <option value="honor">Honor / Huawei</option>
              <option value="other">Другой телефон</option>
            </select>

            <label class="fw-semibold text-dark mb-2 d-block" for="calcRepair">Что случилось</label>
            <select id="calcRepair" class="form-select form-select-lg mb-4">
              <option value="screen">Разбит экран</option>
              <option value="battery">Быстро садится батарея</option>
              <option value="charging">Не заряжается / сломан разъём</option>
              <option value="camera">Не работает камера</option>
              <option value="water">Упал в воду</option>
              <option value="other">Другое</option>
            </select>

            <div class="bg-white rounded-4 p-4 text-center">
              <div class="small text-dark opacity-75 mb-1">Примерная стоимость</div>
              <div class="fs-2 fw-bold text-primary" id="calcResult">от 1 200 ₽</div>
              <div class="small text-dark opacity-75 mt-1">Диагностика бесплатная</div>
            </div>

            <div class="text-center mt-4">
              <a href="#request" class="btn btn-primary rounded-pill px-4 fw-semibold">
                Уточнить точную цену
              </a>
            </div>

          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= ЦЕНЫ (якорь #prices) ================= -->
  <section id="prices" class="py-5 bg-light">
    <div class="container">

      <h2 class="fw-bold text-dark text-center mb-5">Популярные услуги</h2>

      <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
          <div class="bg-white rounded-4 shadow-sm p-4 h-100">
            <h4 class="h6 fw-bold text-dark mb-2">Замена экрана iPhone</h4>
            <p class="fs-4 fw-bold text-primary mb-0">от 2 500 ₽</p>
          </div>
        </div>
        <div class="col">
          <div class="bg-white rounded-4 shadow-sm p-4 h-100">
            <h4 class="h6 fw-bold text-dark mb-2">Замена аккумулятора</h4>
            <p class="fs-4 fw-bold text-primary mb-0">от 1 500 ₽</p>
          </div>
        </div>
        <div class="col">
          <div class="bg-white rounded-4 shadow-sm p-4 h-100">
            <h4 class="h6 fw-bold text-dark mb-2">Ремонт разъёма зарядки</h4>
            <p class="fs-4 fw-bold text-primary mb-0">от 1 200 ₽</p>
          </div>
        </div>
      </div>

      <div class="text-center mt-4">
        <a href="prices.php" class="btn btn-outline-dark rounded-pill px-4 fw-semibold">Полный прайс-лист</a>
      </div>

    </div>
  </section>

  <!-- ================= ОТЗЫВЫ (якорь #reviews) ================= -->
  <section id="reviews" class="py-5 bg-light">
    <div class="container">

      <h2 class="fw-bold text-dark text-center mb-2">Что говорят клиенты</h2>
      <p class="text-dark opacity-75 text-center mb-5">
        Отзывы с&nbsp;карт:
        <a href="https://yandex.ru/maps/?text=Доктор Гаджет Улан-Удэ" class="text-decoration-none" target="_blank" rel="noopener">Яндекс</a> ·
        <a href="https://2gis.ru/ulan-ude/search/Доктор Гаджет" class="text-decoration-none" target="_blank" rel="noopener">2ГИС</a>
      </p>

      <div class="row row-cols-1 row-cols-md-3 g-4">
        <!-- Замените тексты на реальные отзывы с ваших карточек в картах — цитируйте дословно -->
        <div class="col">
          <div class="bg-white rounded-4 shadow-sm p-4 h-100 d-flex flex-column">
            <div class="text-warning mb-2">★★★★★</div>
            <p class="text-dark flex-grow-1">«Разбила экран, думала телефон под замену. Починили при мне за полчаса, дешевле, чем в двух других местах называли».</p>
            <div class="fw-semibold text-dark">— Анастасия</div>
          </div>
        </div>
        <div class="col">
          <div class="bg-white rounded-4 shadow-sm p-4 h-100 d-flex flex-column">
            <div class="text-warning mb-2">★★★★★</div>
            <p class="text-dark flex-grow-1">«Ноутбук грелся и выключался. Почистили, заменили термопасту — теперь тихий и не выключается. Сказали, как самому не доводить до такого».</p>
            <div class="fw-semibold text-dark">— Дмитрий</div>
          </div>
        </div>
        <div class="col">
          <div class="bg-white rounded-4 shadow-sm p-4 h-100 d-flex flex-column">
            <div class="text-warning mb-2">★★★★★</div>
            <p class="text-dark flex-grow-1">«Утопил телефон в чае. Сказали честно: шансов немного, но попробовали — высушили и оживили. Не взяли лишнего».</p>
            <div class="fw-semibold text-dark">— Сергей</div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= ЧАСТЫЕ ВОПРОСЫ (якорь #faq) ================= -->
  <section id="faq" class="py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">

          <h2 class="fw-bold text-dark text-center mb-5">Частые вопросы</h2>

          <div class="vstack gap-3">
            <details class="faq-item">
              <summary>Сколько ждать ремонт?</summary>
              <p class="text-dark opacity-75">Замена экрана или аккумулятора — при вас, от 20 минут. Сложный ремонт (после воды, пайка) — обычно 1–3 дня, назовём срок сразу после диагностики.</p>
            </details>
            <details class="faq-item">
              <summary>Даёте гарантию?</summary>
              <p class="text-dark opacity-75">Да, 30 дней на работы и установленные запчасти. Если что-то пойдёт не так — переделаем бесплатно.</p>
            </details>
            <details class="faq-item">
              <summary>А если не почините?</summary>
              <p class="text-dark opacity-75">Диагностика бесплатная в любом случае. Если ремонт невозможен или нецелесообразен — честно скажем и вернём устройство в исходном виде. С вас — ноль рублей.</p>
            </details>
            <details class="faq-item">
              <summary>Как можно оплатить?</summary>
              <p class="text-dark opacity-75">Наличными, картой или переводом — как удобно.</p>
            </details>
            <details class="faq-item">
              <summary>Нужно ли записываться заранее?</summary>
              <p class="text-dark opacity-75">Не обязательно: приходите в рабочие часы, примем без записи. Но можно позвонить — подскажем, свободен ли мастер и есть ли нужная запчасть.</p>
            </details>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- ================= ЗАЯВКА (якорь #request) ================= -->
  <section id="request" class="py-5 bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-6">

          <h2 class="fw-bold text-dark text-center mb-2">Опишите поломку</h2>
          <p class="text-dark opacity-75 text-center mb-4">Перезвоним в&nbsp;течение 10&nbsp;минут в&nbsp;рабочее время и&nbsp;подскажем цену. Диагностика бесплатная.</p>

          <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5">
            <!--
              Форма работает без сервера: собирает текст и открывает WhatsApp
              с готовым сообщением. Если мессенджеров нет — замените обработчик
              на обычный звонок или подключите сервис приёма заявок.
            -->
            <form id="requestForm">
              <div class="mb-3">
                <label for="reqName" class="form-label fw-semibold text-dark">Ваше имя</label>
                <input type="text" class="form-control form-control-lg" id="reqName" placeholder="Как к вам обращаться">
              </div>
              <div class="mb-3">
                <label for="reqProblem" class="form-label fw-semibold text-dark">Что случилось с устройством</label>
                <textarea class="form-control" id="reqProblem" rows="3"
                          placeholder="Например: iPhone 12, разбил экран, телефон включается"></textarea>
              </div>
              <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-send me-2"></i>Отправить заявку
              </button>
              <p class="small text-dark opacity-75 text-center mt-3 mb-0">
                Заявка откроется в WhatsApp — останется только нажать «отправить».
              </p>
            </form>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- ================= ПОДСКАЗКА: ЗИМА ================= -->
  <section class="py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="bg-light rounded-4 p-4 p-lg-5 d-flex gap-3">
            <i class="bi bi-snow fs-2 text-primary"></i>
            <div>
              <h3 class="h5 fw-bold text-dark mb-2">Совет на зиму</h3>
              <p class="text-dark opacity-75 mb-0">
                На улан-удэнском морозе литий-ионные батареи теряют заряд заметно быстрее —
                телефон может выключаться и при 30–40% заряда. Это не поломка, а физика:
                возвращайтесь в тепло, и батарея «оживёт». Но если телефон выключается и в тепле —
                несите, скорее всего, батарея деградировала и требует замены.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= КОНТАКТЫ И АДРЕС (якорь #contacts) ================= -->
  <section id="contacts" class="py-5 bg-light">
    <div class="container">

      <h2 class="fw-bold text-dark text-center mb-5">Контакты и адрес</h2>

      <div class="row g-4">

        <!-- Колонка 1: как нас найти -->
        <div class="col-lg-6">
          <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5 h-100">

            <h3 class="h5 fw-bold text-dark mb-4"><i class="bi bi-geo-alt text-primary me-2"></i>Адрес</h3>
            <p class="fs-5 text-dark mb-1">г. Улан-Удэ, Крестьянский рынок</p>
            <p class="text-dark opacity-75 mb-4">павильон №10</p>

            <!-- Как найти: замените детали проезда на свои реальные -->
            <h3 class="h5 fw-bold text-dark mb-2"><i class="bi bi-signpost-split text-primary me-2"></i>Как нас найти</h3>
            <p class="text-dark opacity-75 mb-4">
              Заходите на рынок с главного входа, идите по центральному ряду до конца —
              павильон №10 слева, у нас вывеска «Доктор Гаджет». Рядом бесплатная парковка.
            </p>

            <h3 class="h5 fw-bold text-dark mb-3"><i class="bi bi-clock text-primary me-2"></i>Режим работы</h3>
            <p class="fs-5 text-dark mb-4">Ежедневно с 10:00 до 19:00, без перерывов и выходных</p>

            <h3 class="h5 fw-bold text-dark mb-3"><i class="bi bi-telephone text-primary me-2"></i>Телефон</h3>
            <p class="fs-5 mb-4">
              <a href="tel:+79146311010" class="fw-bold text-decoration-none">+7 (914) 610-10-10</a>
            </p>

            <!-- Быстрые ссылки: постройка маршрута и отзывы -->
            <div class="d-flex gap-2 flex-wrap">
              <a href="https://yandex.ru/maps/?text=Доктор Гаджет Улан-Удэ" target="_blank" rel="noopener"
                 class="btn btn-outline-dark rounded-pill px-4">
                <i class="bi bi-signpost-2 me-1"></i>Маршрут в Яндекс Картах
              </a>
              <a href="https://2gis.ru/ulan-ude/search/Доктор Гаджет" target="_blank" rel="noopener"
                 class="btn btn-outline-dark rounded-pill px-4">
                <i class="bi bi-signpost-2 me-1"></i>Маршрут в 2ГИС
              </a>
            </div>

          </div>
        </div>

        <!-- Колонка 2: карта -->
        <div class="col-lg-6">
          <div class="bg-white rounded-4 shadow-sm p-3 h-100 d-flex flex-column">
            <div class="ratio ratio-16x9 rounded-3 overflow-hidden flex-grow-1">
              <!-- Точную метку вставьте: Яндекс Карты → «⋯» → «Поделиться» → «Код для вставки» -->
              <iframe
                src="https://yandex.ru/map-widget/v1/?text=Улан-Удэ%20Крестьянский%20рынок&z=15"
                title="Доктор Гаджет на карте Улан-Удэ"
                allowfullscreen
                loading="lazy"></iframe>
            </div>
            <p class="small text-dark opacity-75 text-center mt-3 mb-0">
              Павильон №10, ряд с ремонтом электроники. Диагностика бесплатная.
            </p>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- ================= ПОДВАЛ ================= -->
  <footer class="bg-dark text-white py-5">
    <div class="container">

      <div class="row gy-4">

        <div class="col-lg-4">
          <div class="d-flex align-items-center mb-3">
            <img src="logo.jpg" alt="Логотип Доктор Гаджет" width="40" height="40" class="rounded-circle me-2">
            <span class="fs-5 fw-bold">Доктор Гаджет<span class="text-warning">.ru</span></span>
          </div>
          <p class="text-white opacity-75 mb-0 small">
            Ремонт смартфонов, ноутбуков и планшетов в&nbsp;Улан-Удэ. Ремонт при вас,
            бесплатная диагностика и&nbsp;гарантия на&nbsp;работы и&nbsp;запчасти.
          </p>
        </div>

        <div class="col-lg-4">
          <h5 class="fw-bold mb-3">Разделы</h5>
          <ul class="list-unstyled mb-0">
            <li class="mb-2"><a href="prices.php" class="text-white text-decoration-none opacity-75">Цены</a></li>
            <li class="mb-2"><a href="#about" class="text-white text-decoration-none opacity-75">О компании</a></li>
            <li class="mb-2"><a href="#reviews" class="text-white text-decoration-none opacity-75">Отзывы</a></li>
            <li><a href="#contacts" class="text-white text-decoration-none opacity-75">Контакты и адрес</a></li>
          </ul>
        </div>

        <div class="col-lg-4">
          <h5 class="fw-bold mb-3">Контакты</h5>
          <p class="mb-2 opacity-75 small">
            <i class="bi bi-geo-alt me-1"></i>г. Улан-Удэ, Крестьянский рынок, павильон №10
          </p>
          <p class="mb-2 opacity-75 small">
            <i class="bi bi-clock me-1"></i>Ежедневно с 10:00 до 19:00
          </p>
          <a href="tel:+79146311010" class="btn btn-primary rounded-pill px-4 mt-2">
            <i class="bi bi-telephone me-1"></i>+7 (914) 610-10-10
          </a>
        </div>

      </div>

      <hr class="border-secondary my-4">

    </div>
  </footer>

  <!-- ================= ПЛАВАЮЩАЯ КНОПКА ЗВОНКА (только мобильные) ================= -->
  <div class="mobile-call-bar">
    <a href="tel:+79146311010" class="btn btn-primary btn-lg w-100">
      <i class="bi bi-telephone-fill me-2"></i>Позвонить: +7 (914) 610-10-10
    </a>
  </div>

  <!-- ================= МОДАЛКА ВХОДА / РЕГИСТРАЦИИ ================= -->
  <div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 border-0">

        <div class="modal-header border-0 pb-0">
          <ul class="nav nav-pills w-100 justify-content-center" role="tablist">
            <li class="nav-item">
              <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabLogin" type="button">Вход</button>
            </li>
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabRegister" type="button">Регистрация</button>
            </li>
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
        </div>

        <div class="modal-body p-4 pt-3">
          <div class="tab-content">

            <!-- ВХОД -->
            <div class="tab-pane fade show active" id="tabLogin">
              <form id="loginForm" novalidate>
                <div class="mb-3">
                  <label for="loginPhone" class="form-label fw-semibold">Телефон</label>
                  <input type="tel" class="form-control form-control-lg" id="loginPhone"
                         placeholder="+7 (___) ___-__-__" required>
                </div>
                <div class="mb-3">
                  <label for="loginPass" class="form-label fw-semibold">Пароль</label>
                  <input type="password" class="form-control form-control-lg" id="loginPass" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Войти</button>
                <p class="small text-center mb-0">
                  <a href="#" class="text-decoration-none" data-bs-toggle="pill" data-bs-target="#tabRegister">Создать аккаунт</a>
                </p>
              </form>
            </div>

            <!-- РЕГИСТРАЦИЯ -->
            <div class="tab-pane fade" id="tabRegister">
              <form id="registerForm" novalidate>
                <div class="mb-3">
                  <label for="regName" class="form-label fw-semibold">Имя</label>
                  <input type="text" class="form-control form-control-lg" id="regName" required>
                </div>
                <div class="mb-3">
                  <label for="regPhone" class="form-label fw-semibold">Телефон</label>
                  <input type="tel" class="form-control form-control-lg" id="regPhone" required>
                </div>
                <div class="mb-3">
                  <label for="regPass" class="form-label fw-semibold">Пароль (минимум 6 символов)</label>
                  <input type="password" class="form-control form-control-lg" id="regPass" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Зарегистрироваться</button>
                <p class="small text-center mb-0">
                  <a href="#" class="text-decoration-none" data-bs-toggle="pill" data-bs-target="#tabLogin">Уже есть аккаунт? Войти</a>
                </p>
              </form>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- ================= JAVASCRIPT ================= -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // ===== Бургер-меню: закрываем панель при переходе по якорю =====
    document.querySelectorAll('#appMenu a[href^="#"]').forEach(link => {
      link.addEventListener('click', () => {
        const menu = bootstrap.Offcanvas.getInstance(document.getElementById('appMenu'));
        if (menu) menu.hide();
      });
    });

    // При нажатии «Войти» из меню — закрываем меню, открываем модалку
    document.getElementById('menuAuthBtn').addEventListener('click', () => {
      const menu = bootstrap.Offcanvas.getInstance(document.getElementById('appMenu'));
      if (menu) menu.hide();
    });

    // ===== Калькулятор цены =====
    // Подставьте свои реальные цены — сейчас значения примерные
    const PRICE = {
      iphone:  { screen: 2500, battery: 2000, charging: 1500, camera: 1800, water: 3000, other: 1000 },
      samsung: { screen: 2200, battery: 1800, charging: 1300, camera: 1600, water: 3000, other: 1000 },
      xiaomi:  { screen: 1800, battery: 1500, charging: 1200, camera: 1400, water: 2500, other: 900  },
      honor:   { screen: 1900, battery: 1500, charging: 1200, camera: 1400, water: 2500, other: 900  },
      other:   { screen: 2000, battery: 1600, charging: 1200, camera: 1400, water: 2500, other: 900  }
    };

    const modelSelect = document.getElementById('calcModel');
    const repairSelect = document.getElementById('calcRepair');
    const calcResult = document.getElementById('calcResult');

    function updateCalc() {
      const price = PRICE[modelSelect.value][repairSelect.value];
      calcResult.textContent = 'от ' + price.toLocaleString('ru-RU') + ' ₽';
    }
    modelSelect.addEventListener('change', updateCalc);
    repairSelect.addEventListener('change', updateCalc);
    updateCalc();

    // ===== Форма заявки: открывает WhatsApp с готовым сообщением =====
    document.getElementById('requestForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const name = document.getElementById('reqName').value.trim();
      const problem = document.getElementById('reqProblem').value.trim();
      if (!problem) {
        document.getElementById('reqProblem').focus();
        return;
      }
      const text = 'Здравствуйте! Заявка с сайта Доктор Гаджет.' +
        (name ? ' Меня зовут ' + name + '.' : '') +
        ' Проблема: ' + problem;
      // Замените номер на свой WhatsApp (79146311010 — ваш)
      window.open('https://wa.me/79146311010?text=' + encodeURIComponent(text), '_blank');
    });

    // ===== Модалка входа / регистрации =====
    // Пока работает в демо-режиме: проверяет поля и показывает сообщение.
    // Для реального входа нужен серверный обработчик, например auth.php.
    function handleAuth(formId, okMessage, defaultText) {
      document.getElementById(formId).addEventListener('submit', function (e) {
        e.preventDefault();
        if (!this.checkValidity()) {
          this.classList.add('was-validated');
          return;
        }
        // Здесь будет отправка на сервер, например:
        // fetch('auth.php', { method: 'POST', body: new FormData(this) })
        const btn = this.querySelector('button[type="submit"]');
        btn.textContent = okMessage;
        btn.classList.replace('btn-primary', 'btn-success');
        setTimeout(() => {
          bootstrap.Modal.getInstance(document.getElementById('authModal')).hide();
          btn.textContent = defaultText;
          btn.classList.replace('btn-success', 'btn-primary');
          this.reset();
          this.classList.remove('was-validated');
        }, 1500);
      });
    }
    handleAuth('loginForm', 'Готово!', 'Войти');
    handleAuth('registerForm', 'Аккаунт создан!', 'Зарегистрироваться');
  </script>

  <!--
    ================= ЯНДЕКС МЕТРИКА =================
    1. Зайдите на metrika.yandex.ru и создайте счётчик для вашего сайта
    2. Скопируйте предложенный код и вставьте его сюда, вместо этого комментария
    Без счётчика вы не увидите, сколько людей приходят и где теряются.
  -->

</body></html>
