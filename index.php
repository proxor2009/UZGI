<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Уральский завод гибочных изделий</title>
    <meta name="description" content="Производство гибочных изделий, металлоконструкций и изделий по чертежам заказчика.">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <div class="container nav">
            <div class="logo">
    <img src="logo.png" alt="Логотип" style="height:50px;">
            </div>
            <nav>
                <a href="#about">О заводе</a>
                <a href="#products">Продукция</a>
                <a href="#advantages">Преимущества</a>
                <a href="#contacts">Контакты</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <p class="badge">Производство металлических изделий</p>
                    <h1>Уральский завод гибочных изделий</h1>
                    <p class="hero-text">
                        Изготавливаем гибочные изделия, элементы металлоконструкций и детали по чертежам заказчика.
                        Работаем с промышленными и строительными компаниями.
                    </p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="#contacts">Оставить заявку</a>
                        <a class="btn btn-secondary" href="#products">Смотреть продукцию</a>
                    </div>
                </div>
                <div class="hero-card">
                    <h3>Что делаем</h3>
                    <ul>
                        <li>Гибка листового металла</li>
                        <li>Изделия по техническому заданию</li>
                        <li>Серийное и штучное производство</li>
                        <li>Соблюдение сроков поставки</li>
                    </ul>
                </div>
            </div>
        </section>

        <section id="about" class="section">
            <div class="container">
                <h2>О заводе</h2>
                <p class="section-text">
                    Уральский завод гибочных изделий - производственное предприятие, специализирующееся на изготовлении
                    металлических деталей и гибочных изделий для строительной, промышленной и инфраструктурной сфер.
                </p>
                <div class="cards-3">
                    <div class="card">
                        <h3>Современное производство</h3>
                        <p>Работаем на оборудовании для точной гибки и обработки металла.</p>
                    </div>
                    <div class="card">
                        <h3>Работа по чертежам</h3>
                        <p>Изготавливаем изделия по размерам и техническому заданию заказчика.</p>
                    </div>
                    <div class="card">
                        <h3>Контроль качества</h3>
                        <p>Следим за точностью исполнения и стабильностью партии.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="products" class="section section-dark">
            <div class="container">
                <h2>Продукция</h2>
                <div class="cards-3">
                    <div class="card dark">
                        <h3>Гнутые профили</h3>
                        <p>Изготовление типовых и нестандартных профилей под задачи производства и строительства.</p>
                    </div>
                    <div class="card dark">
                        <h3>Металлические элементы</h3>
                        <p>Кронштейны, уголки, крепежные элементы, усилители и другие детали.</p>
                    </div>
                    <div class="card dark">
                        <h3>Изделия на заказ</h3>
                        <p>Производство по индивидуальным чертежам, эскизам и техническому заданию.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="advantages" class="section">
            <div class="container">
                <h2>Почему выбирают нас</h2>
                <div class="advantages">
                    <div class="advantage"><span>01</span><p>Быстрый расчет заказа</p></div>
                    <div class="advantage"><span>02</span><p>Точное соблюдение размеров</p></div>
                    <div class="advantage"><span>03</span><p>Работаем с оптовыми партиями</p></div>
                    <div class="advantage"><span>04</span><p>Надежные сроки производства</p></div>
                </div>
            </div>
        </section>

        <section id="contacts" class="section contact-section">
            <div class="container contact-grid">
                <div>
                    <h2>Контакты</h2>
                    <p>Свяжитесь с нами для расчета стоимости и сроков производства.</p>
                    <ul class="contact-list">
                        <li><strong>Телефон:</strong> +7 (900) 000-00-00</li>
                        <li><strong>Email:</strong> info@uzgi.ru</li>
                        <li><strong>Адрес:</strong> Челябинская область, Россия</li>
                    </ul>
                </div>

                <form class="contact-form" action="send.php" method="POST">
                    <input type="text" name="name" placeholder="Ваше имя" required>
                    <input type="tel" name="phone" placeholder="Телефон" required>
                    <textarea name="message" rows="5" placeholder="Что нужно изготовить?" required></textarea>
                    <button type="submit" class="btn btn-primary full">Отправить заявку</button>
                </form>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-row">
            <p>© 2026 Уральский завод гибочных изделий</p>
            <p>Сайт разработан для учебной практики</p>
        </div>
    </footer>
</body>
</html>