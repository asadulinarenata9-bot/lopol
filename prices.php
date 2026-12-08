<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Цены на ремонт — Доктор Гаджет</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .btn-accent {
      background-color: #E5232E;
      color: #fff;
      font-weight: 600;
    }
    .btn-accent:hover { background-color: #c91b25; color: #fff; }

    .price-table th, .price-table td {
      padding: 0.9rem 1rem;
    }
    .price-table thead th {
      background-color: #F5F5F7;
      font-weight: 600;
      border-bottom: 2px solid #dee2e6;
    }
  </style>
</head>
<body>

  <!-- ===== Шапка (как на главной) ===== -->
  <header class="bg-white py-3 border-bottom">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
      <a class="d-flex align-items-center text-decoration-none" href="index.php">
        <img src="logo.jpg" alt="Доктор Гаджет" width="48" height="48" class="rounded-circle">
        <span class="fs-4 fw-bold text-dark ms-2">Доктор Гаджет<span class="text-danger">.ru</span></span>
      </a>
      <a href="tel:+79146311010" class="btn btn-dark rounded-pill px-4">+7 (914) 610-10-10</a>
    </div>
  </header>

  <!-- ===== Меню категорий с синей полосой ===== -->
  <nav class="bg-white border-bottom">
    <div class="container">
      <ul class="nav justify-content-center justify-content-lg-between py-3 flex-wrap">
        <li class="nav-item dropdown">
          <a class="nav-link text-dark dropdown-toggle" href="#" data-bs-toggle="dropdown">Ремонт Apple</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#apple">Ремонт iPhone</a></li>
            <li><a class="dropdown-item" href="#apple">Ремонт MacBook</a></li>
            <li><a class="dropdown-item" href="#apple">Ремонт iPad</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link text-dark dropdown-toggle" href="#phones" >Ремонт телефонов</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#phones">Samsung</a></li>
            <li><a class="dropdown-item" href="#phones">Xiaomi</a></li>
            <li><a class="dropdown-item" href="#phones">Honor / Huawei</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link text-dark dropdown-toggle" href="#laptops">Ремонт ноутбуков</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#laptops">Замена экрана</a></li>
            <li><a class="dropdown-item" href="#laptops">Переустановка Windows</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link text-dark dropdown-toggle" href="#tablets">Ремонт планшетов</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#tablets">Замена экрана</a></li>
            <li><a class="dropdown-item" href="#tablets">Замена аккумулятора</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link text-dark dropdown-toggle" href="#other">Ремонт других устройств</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#other">Наушники</a></li>
            <li><a class="dropdown-item" href="#other">Мелкая техника</a></li>
          </ul>
        </li>
      </ul>
    </div>
    <!-- Синяя полоса-подчёркивание под меню -->
    <div style="height: 6px; background-color: #1E4E9C;"></div>
  </nav>

  <!-- ===== Заголовок страницы ===== -->
  <section class="py-5">
    <div class="container">
      <h1 class="display-5 fw-bold text-dark mb-3">Цены на ремонт</h1>
      <p class="fs-5 text-dark mb-0">Диагностика бесплатная. Цены указаны за работу, запчасти считаются отдельно.</p>
    </div>
  </section>

  <!-- ===== Ремонт Apple ===== -->
  <section id="apple" class="pb-5">
    <div class="container">
      <h2 class="fw-bold mb-4">Ремонт Apple</h2>
      <div class="table-responsive">
        <table class="table price-table align-middle bg-white rounded-3 shadow-sm">
          <thead>
            <tr>
              <th>Услуга</th>
              <th>Время</th>
              <th>Цена</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>Замена экрана iPhone</td><td>от 30 минут</td><td>от 1 500 ₽</td></tr>
            <tr><td>Замена аккумулятора iPhone</td><td>20 минут</td><td>от 990 ₽</td></tr>
            <tr><td>Замена разъёма зарядки</td><td>40 минут</td><td>от 1 200 ₽</td></tr>
            <tr><td>Замена камеры</td><td>30 минут</td><td>от 1 100 ₽</td></tr>
            <tr><td>Чистка после воды</td><td>от 1 часа</td><td>от 1 500 ₽</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ===== Ремонт телефонов ===== -->
  <section id="phones" class="pb-5">
    <div class="container">
      <h2 class="fw-bold mb-4">Ремонт телефонов</h2>
      <div class="table-responsive">
        <table class="table price-table align-middle bg-white rounded-3 shadow-sm">
          <thead>
            <tr>
              <th>Услуга</th>
              <th>Время</th>
              <th>Цена</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>Замена экрана Samsung / Xiaomi</td><td>от 30 минут</td><td>от 1 300 ₽</td></tr>
            <tr><td>Замена аккумулятора</td><td>20 минут</td><td>от 890 ₽</td></tr>
            <tr><td>Замена разъёма зарядки</td><td>40 минут</td><td>от 1 000 ₽</td></tr>
            <tr><td>Замена динамика / микрофона</td><td>30 минут</td><td>от 800 ₽</td></tr>
            <tr><td>Прошивка, сброс до заводских</td><td>30 минут</td><td>от 600 ₽</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ===== Ремонт ноутбуков ===== -->
  <section id="laptops" class="pb-5">
    <div class="container">
      <h2 class="fw-bold mb-4">Ремонт ноутбуков</h2>
      <div class="table-responsive">
        <table class="table price-table align-middle bg-white rounded-3 shadow-sm">
          <thead>
            <tr>
              <th>Услуга</th>
              <th>Время</th>
              <th>Цена</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>Замена экрана</td><td>от 1 часа</td><td>от 2 500 ₽</td></tr>
            <tr><td>Замена клавиатуры</td><td>от 1 часа</td><td>от 1 800 ₽</td></tr>
            <tr><td>Чистка системы охлаждения</td><td>от 1 часа</td><td>от 1 500 ₽</td></tr>
            <tr><td>Переустановка Windows</td><td>от 1 часа</td><td>от 900 ₽</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ===== Ремонт планшетов ===== -->
  <section id="tablets" class="pb-5">
    <div class="container">
      <h2 class="fw-bold mb-4">Ремонт планшетов</h2>
      <div class="table-responsive">
        <table class="table price-table align-middle bg-white rounded-3 shadow-sm">
          <thead>
            <tr>
              <th>Услуга</th>
              <th>Время</th>
              <th>Цена</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>Замена экрана</td><td>от 1 часа</td><td>от 1 800 ₽</td></tr>
            <tr><td>Замена аккумулятора</td><td>от 40 минут</td><td>от 1 200 ₽</td></tr>
            <tr><td>Замена разъёма зарядки</td><td>от 1 часа</td><td>от 1 300 ₽</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ===== Другие устройства ===== -->
  <section id="other" class="pb-5">
    <div class="container">
      <h2 class="fw-bold mb-4">Ремонт других устройств</h2>
      <div class="table-responsive">
        <table class="table price-table align-middle bg-white rounded-3 shadow-sm">
          <thead>
            <tr>
              <th>Услуга</th>
              <th>Время</th>
              <th>Цена</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>Ремонт наушников (замена АКБ)</td><td>от 40 минут</td><td>от 900 ₽</td></tr>
            <tr><td>Ремонт смарт-часов</td><td>от 1 часа</td><td>от 1 200 ₽</td></tr>
            <tr><td>Ремонт роутеров, приставок</td><td>от 1 часа</td><td>от 800 ₽</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ===== Призыв позвонить ===== -->
  <section class="bg-light py-5">
    <div class="container text-center">
      <h3 class="fw-bold mb-3">Не нашли свою услугу?</h3>
      <p class="fs-5 mb-4">Позвоните — назовём цену за 2 минуты. Диагностика бесплатная.</p>
      <a href="tel:+79146311010" class="btn btn-accent btn-lg px-5">+7 (914) 610-10-10</a>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
