<?php
    require_once 'includes/config.php';

    $query = "SELECT * FROM homepage_content";
    $result = $conn->query($query);
    $content = [];
    while ($row = $result->fetch_assoc()) {
        $content[$row['section_name']] = $row['content'];
    }

    $products_query = "SELECT * FROM products WHERE is_active = TRUE";
    $products_result = $conn->query($products_query);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Молочная продукция "Белый Замок"</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/media.css">
</head>
<body>
    <section class="hero" id="scrollTop">
        <header class="hero__header center">
            <nav class="hero__nav">
                <ul class="hero__menu">
                    <li class="hero__item"><a class="hero__link" href="#aboutUs">О компании</a></li>
                    <li class="hero__item"><a class="hero__link" href="#products">Продукция</a></li>
                    <li class="hero__item"><a class="hero__link" href="#news">Новости/Акции </a></li>
                </ul>

                <a href="#scrollTop"><img class="hero__logo" src="./imgs/logoHero.svg" alt="Холод - логотип"></a>

                <a href="#" class="hero__mini-menu"><img src="./imgs/menu.svg" alt="Меню"></a>

                <ul class="hero__menu">
                    <li class="hero__item"><a class="hero__link" href="#quality">Качество/производство</a></li>
                    <li class="hero__item"><a class="hero__link" href="#faq">FAQ</a></li>
                    <li class="hero__item"><a class="hero__link" href="#map">Где купить?</a></li>
                </ul>
            </nav>
        </header>

        <div class="hero__box center">
            <div class="hero__textBox">            
                <h1 class="hero__title">БЕЛЫЙ ЗАМОК</h1>
                <p class="hero__text">Настоящее молоко из Кузбасса. Традиции качества на вашей кухне</p>
                <a class="hero__link hero__link_underline" href="#products">Перейти к продукции</a>
            </div>
    
            <img class="hero__logo-product" src="./imgs/logo.png" alt="Белый Замок - логотип">
        </div>
    </section>

    <main class="main">
        <section class="about-us" id="aboutUs">
            <div class="about-us__content center">
                <p class="about-us__description">Группа компаний «Холод» - крупное производственное объединение Алтайского края, 
                    развивающее следующие направления деятельности – молочное животноводство, 
                    растениеводство и переработку молока. Профессиональный опыт и знания, наличие современных технологий, 
                    надежные партнерские взаимоотношения позволяют команде ГК Холод смело двигаться вперед, 
                    ставить перед собой новые цели и добиваться их осуществления.
                </p>

                <div class="about-us__table">
                    <div class="about-us__col about-us__col_rightline">
                        <div class="about-us__pad about-us__pad_underline">
                            <p class="about-us__row-title about-us__row-title_pad-right">50 000</p>
                            <p class="about-us__row about-us__row_pad-right">тонн продукции в год</p>
                        </div>
                        <div class="about-us__pad about-us__pad_top-pad">
                            <p class="about-us__row-title about-us__row-title_pad-right">1998 г.</p>
                            <p class="about-us__row about-us__row_pad-right">контроль качества с прошлого столетия</p>
                        </div>
                    </div>

                    <div class="about-us__col">
                        <div class="about-us__pad about-us__pad_underline">
                            <p class="about-us__row-title about-us__row-title_pad-left">2500</p>
                            <p class="about-us__row about-us__row_pad-left">Нас более 2500 человек</p>
                        </div>
                        <div class="about-us__pad about-us__pad_top-pad">
                            <p class="about-us__row-title about-us__row-title_pad-left">+ 5 %</p>
                            <p class="about-us__row about-us__row_pad-left">рост переработки</p>
                        </div>
                    </div>
                </div>

                <button class="about-us__btn" onclick="window.open('./aboutUs.html')">О КОМПАНИИ</button>
            </div>

            <img class="about-us__img-one" src="./imgs/secondLogo.png" alt="Холод - логотип">
            <img class="about-us__img-two" src="./imgs/secondLogo.png" alt="Холод - логотип">
        </section>

        <section class="products center" id="products">
            <h2 class="main__title">Продукция</h2>

            <div class="products__cards">
                <a class="products__link" href="#">
                    <article class="products__card products__card_first-img">
                        <p class="products__name">Цельномолочная продукция</p>
                    </article>
                </a>

                <a class="products__link" href="#">
                    <article class="products__card products__card_second-img">
                        <p class="products__name">Сыры, масло, сухие молочные продукты</p>
                    </article>
                </a>

                <a class="products__link" href="#">
                    <article class="products__card products__card_third-img">
                        <p class="products__name">Растениеводческая продукция</p>
                    </article>
                </a>
            </div>
        </section>

        <section class="news center" id="news">
            <div>
                <h2 class="main__title">Новости и акции</h2>
    
                <div class="news__cards">
                    <article class="news__card news__card_first-img" data-modal="modal1">
                        <p class="news__name">Реферальная программа для сотрудников ГК "Холод".</p>
                        <p class="news__date">30 Окт 2023</p>
                    </article>
    
                    <article class="news__card news__card_second-img" data-modal="modal2">
                        <p class="news__name">Сметана ООО "Холод" - одна из лучших в России!</p>
                        <p class="news__date">27 Янв 2023</p>
                    </article>
    
                    <article class="news__card news__card_third-img" data-modal="modal3">
                        <p class="news__name">Диплом Губернатора - за наивысшие показатели в растениеводстве и животноводстве!</p>
                        <p class="news__date">10 Янв 2023</p>
                    </article>
                </div>
    
                <a class="news__link" href="#">Показать больше новостей и акций</a>
            </div>
        </section>

        <section class="modal" id="modal">
            <div class="modal-box">
                <article class="modal__card" id="modal1">
                    <div class="modal__box">
                        <img class="modal__img" src="./imgs/newsOne.jpg" alt="">
                        <div class="modal__text">
                            <p class="modal__name">Диплом Губернатора - за наивысшие показатели в растениеводстве и животноводстве!</p>
                            <p class="modal__description">
                                <span>01 декабря в Алтайском краевом театре драмы имени Василия Шукшина состоялось торжественное собрание, 
                                    посвященное Дню работника сельского хозяйства и перерабатывающей промышленности.</span>
                                    <span>На мероприятии Глава региона В.П. Томенко вручил Диплом Губернатора Алтайского края коллективу ООО «Правый берег» 
                                        в лице директора хозяйства Е.Н. Горбатенко за достижение в 2022 году в рамках краевого трудового соревнования 
                                        агропромышленного комплекса Алтайского края наивысших показателей в сфере производства продукции 
                                        животноводства и растениеводства по Центральной зоне.</span>
                            </p>
                             <p class="modal__date">30 Окт 2023</p>
                        </div>
                    </div>
                </article>
                
                <article class="modal__card" id="modal2">
                    <div class="modal__box">
                        <img class="modal__img" src="./imgs/newsTwo.jpg" alt="">
                        <div class="modal__text">
                            <p class="modal__name">Диплом Губернатора - за наивысшие показатели в растениеводстве и животноводстве!</p>
                            <p class="modal__description">
                                <span>01 декабря в Алтайском краевом театре драмы имени Василия Шукшина состоялось торжественное собрание, 
                                    посвященное Дню работника сельского хозяйства и перерабатывающей промышленности.</span>
                                    <span>На мероприятии Глава региона В.П. Томенко вручил Диплом Губернатора Алтайского края коллективу ООО «Правый берег» 
                                        в лице директора хозяйства Е.Н. Горбатенко за достижение в 2022 году в рамках краевого трудового соревнования 
                                        агропромышленного комплекса Алтайского края наивысших показателей в сфере производства продукции 
                                        животноводства и растениеводства по Центральной зоне.</span>
                            </p>
                             <p class="modal__date">30 Окт 2023</p>
                        </div>
                    </div>
                </article>

                <article class="modal__card" id="modal3">
                    <div class="modal__box">
                        <img class="modal__img" src="./imgs/newsThree.jpg" alt="">
                        <div class="modal__text">
                            <p class="modal__name">Диплом Губернатора - за наивысшие показатели в растениеводстве и животноводстве!</p>
                            <p class="modal__description">
                                <span>01 декабря в Алтайском краевом театре драмы имени Василия Шукшина состоялось торжественное собрание, 
                                    посвященное Дню работника сельского хозяйства и перерабатывающей промышленности.</span>
                                <span>На мероприятии Глава региона В.П. Томенко вручил Диплом Губернатора Алтайского края коллективу ООО «Правый берег» 
                                    в лице директора хозяйства Е.Н. Горбатенко за достижение в 2022 году в рамках краевого трудового соревнования 
                                    агропромышленного комплекса Алтайского края наивысших показателей в сфере производства продукции 
                                    животноводства и растениеводства по Центральной зоне.</span>
                            </p>
                             <p class="modal__date">30 Окт 2023</p>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="quality center" id="quality">
            <h2 class="main__title">Качество и производство</h2>

            <div class="quality__carousel">
                <div class="quality__cards" id="qualityCards">
                    <article class="quality__card">
                        <img class="quality__img" src="./imgs/first.jpg" alt="">
                        <p class="quality__description">Производство продукции на каждом этапе находится под контролем собственной Лаборатории предприятия. 
                            Поэтому качество и безопасность продукции, производимой Группой компаний "Холод", 
                            полноценно обеспечиваются на всей цепочке технологического цикла «Ферма - Производство - Прилавок».
                        </p>
                    </article>

                    <article class="quality__card">
                        <img class="quality__img" src="./imgs/second.jpg" alt="">
                        <p class="quality__description">На ферме высокое качество сырого молока обусловлено контролем содержания, кормления, доения коров, 
                            соблюдения норм охлаждения и хранения молока при температуре +4°С, а также использованием современного оборудования.
                        </p>
                    </article>

                    <article class="quality__card">
                        <img class="quality__img" src="./imgs/third.jpg" alt="">
                        <p class="quality__description">Производство продукции на каждом этапе находится под контролем собственной Лаборатории предприятия. 
                            Поэтому качество и безопасность продукции, производимой Группой компаний "Холод", 
                            полноценно обеспечиваются на всей цепочке технологического цикла «Ферма - Производство - Прилавок».
                        </p>
                    </article>

                    <article class="quality__card">
                        <img class="quality__img" src="./imgs/four.jpg" alt="">
                        <p class="quality__description">Производство продукции на каждом этапе находится под контролем собственной Лаборатории предприятия. 
                            Поэтому качество и безопасность продукции, производимой Группой компаний "Холод", 
                            полноценно обеспечиваются на всей цепочке технологического цикла «Ферма - Производство - Прилавок».
                        </p>
                    </article>

                    <article class="quality__card">
                        <img class="quality__img" src="./imgs/five.jpg" alt="">
                        <p class="quality__description">Производство продукции на каждом этапе находится под контролем собственной Лаборатории предприятия. 
                            Поэтому качество и безопасность продукции, производимой Группой компаний "Холод", 
                            полноценно обеспечиваются на всей цепочке технологического цикла «Ферма - Производство - Прилавок».
                        </p>
                    </article>

                    <article class="quality__card">
                        <img class="quality__img" src="./imgs/six.jpg" alt="">
                        <p class="quality__description">Производство продукции на каждом этапе находится под контролем собственной Лаборатории предприятия. 
                            Поэтому качество и безопасность продукции, производимой Группой компаний "Холод", 
                            полноценно обеспечиваются на всей цепочке технологического цикла «Ферма - Производство - Прилавок».
                        </p>
                    </article>
                    
                    <div class="quality__btn">
                        <img class="quality__left" src="./imgs/left.svg" alt="left">
                        <img class="quality__right" src="./imgs/right.svg" alt="right">
                    </div>
                </div>
                
            </div>

            <p class="quality__text">
                Высокое качество и натуральность - визитная карточка нашей продукции, 
                пользующейся неизменным спросом покупателей на протяжении многих лет. 
            </p>
        </section>

        <section class="faq center" id="faq">
            <h2 class="main__title">FAQ</h2>

            <div class="faq__questions">
                <div class="faq__item">
                    <p class="faq__question">Срок годности нашей продукции?</p>
                    <div class="faq__answer">
                        <p>Срок годности зависит от вида продукции. Молочная продукция хранится от 3 до 14 дней при температуре +2...+6°C.</p>
                    </div>
                </div>
                
                <div class="faq__item">
                    <p class="faq__question">В каких условиях хранится наша продукция?</p>
                    <div class="faq__answer">
                        <p>
                            Наша продукция хранится в специально оборудованных помещениях, 
                            где поддерживается оптимальная температура и влажность, чтобы обеспечить ее свежесть и качество. 
                            Мы строго следим за соблюдением всех санитарных норм и правил, 
                            гарантируя безопасность каждого товара. 
                        </p>
                    </div>
                </div>
                
                <div class="faq__item">
                    <p class="faq__question">Есть ли пастеризация/убой нашей продукции?</p>
                    <div class="faq__answer">
                        <p>Да, вся наша молочная продукция проходит обязательную пастеризацию при температуре 72-75°C для обеспечения безопасности.</p>
                    </div>
                </div>
                
                <div class="faq__item">
                    <p class="faq__question">Наличие Лактозы/жиров в нашей продукции?</p>
                    <div class="faq__answer">
                        <p>Мы предлагаем как обычные, так и обезжиренные варианты продукции. Также имеется линейка безлактозных продуктов.</p>
                    </div>
                </div>

                <div class="faq__item">
                    <p class="faq__question">Есть ли пастеризация/убой нашей продукции?</p>
                    <div class="faq__answer">
                        <p>Да, вся наша молочная продукция проходит обязательную пастеризацию при температуре 72-75°C для обеспечения безопасности.</p>
                    </div>
                </div>
                
                <div class="faq__item">
                    <p class="faq__question">Наличие Лактозы/жиров в нашей продукции?</p>
                    <div class="faq__answer">
                        <p>Мы предлагаем как обычные, так и обезжиренные варианты продукции. Также имеется линейка безлактозных продуктов.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="map center" id="map">
            <h2 class="main__title">Где купить?</h2>
            <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A120c40f982cca326f51078ffafec4957ca67d633651063bacbd50c68164a98b2&amp;width=100%&amp;height=600&amp;lang=ru_RU&amp;scroll=true"></script>
        </section>

        <div class="arrow">
            <a class="arrow__link" href="#scrollTop">
                <svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 19V5M5 12l7-7 7 7"/>
                </svg>
            </a>
        </div>
    </main>
    
    <footer class="footer center">
        <a href="#hero"><img class="footer__logo" src="./imgs/logoHolod.svg" alt="Логотип"></a>

        <div class="footer__container">
            <div class="footer__nav-form">
                <nav class="footer__nav">
                    <div class="footer__menu footer__menu_width">
                        <h3 class="footer__title">Меню</h3>
                        <ul class="footer__list">
                            <li class="footer__item"><a class="footer__link" href="#aboutUs">О компании</a></li>
                            <li class="footer__item"><a class="footer__link" href="#products">Продукция</a></li>
                            <li class="footer__item"><a class="footer__link" href="#news">Новости</a></li>
                            <li class="footer__item"><a class="footer__link" href="#quality">Качество</a></li>
                            <li class="footer__item"><a class="footer__link" href="#faq">FAQ</a></li>
                            <li class="footer__item"><a class="footer__link" href="#map">Где купить?</a></li>
                        </ul>
                    </div>
    
                    <div class="footer__box">
                        <div class="footer__menu">
                            <h3 class="footer__title">Контакты</h3>
                            <ul class="footer__list">
                                <li class="footer__item">8 (38595) 4-55-99</li>
                                <div class="footer__network">
                                    <a class="footer__link" href="https://ok.ru/profile/570055261040">
                                        <img class="footer__img" src="./imgs/class.svg" alt="classmates">
                                    </a>
                                    <a class="footer__link" href="https://vk.com/id419780081">
                                        <img class="footer__img" src="./imgs/vk.svg" alt="vk">
                                    </a>
                                </div>
                            </ul>
                        </div>

                        <div class="footer__menu ">
                            <h3 class="footer__title">Адрес</h3>
                            <ul class="footer__list">
                                <li class="footer__item footer__list_address">659100, Алтайский край г.Заринск, ул.Зеленая, 50</li>
                            </ul>
                        </div>
                    </div>
                </nav>
    
                <form class="form-sub" action="#">
                    <fieldset class="form-sub__field">
                        <legend class="form-sub__text">Получайте наши новости и обновления</legend>
                        <input class="form-sub__input" type="email" placeholder="Ваш e-mail">
                        <button class="form-sub__btn">Подписаться</button>
                    </fieldset>
                </form>
            </div>

            <p class="footer__company">2017-2025 © ООО «Холод» (Группа компаний Холод)</p>
        </div>
    </footer>

    <script src="./assets/js/scroll.js"></script>
    <script src="./assets/js/modal_news.js"></script>
    <script src="./assets/js/slider.js"></script>
    <script src="./assets/js/faq.js"></script>
</body>
</html>