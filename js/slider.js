const swiper = new Swiper(".swiper", {
    lazy: {
    loadPrevNext: true,
    loadPrevNextAmount: 1,
    },
    centeredSlides: true, // 1枚目のスライドを中央にする
    loop: true, // ループさせる
    speed: 500, // 少しゆっくり(デフォルトは300)
    slidesPerView: 1.5, // スライドの表示枚数
    spaceBetween: 50,
    autoplay: { // 自動再生
      delay: 3000, // 3秒後に次のスライド
      disableOnInteraction: false, // 矢印をクリックしても自動再生を止めない
    },
    // ページネーション
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    // 前後の矢印
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});