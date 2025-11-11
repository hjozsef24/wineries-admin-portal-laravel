import $ from "jquery";

const mobileMenu = () => {
  const html = $("html");
  const menu = $(".js-mobile-menu");
  const openMenu = $(".js-open-mobile-menu");
  const closeMenu = $(".js-close-mobile-menu");

  openMenu.on("click", (e) => {
    e.preventDefault();
    html.addClass("has-overlay");
    menu.add(mobileMenu).addClass("is-active");
  });

  closeMenu.on("click", (e) => {
    e.preventDefault();
    html.removeClass("has-overlay");
    menu.add(mobileMenu).removeClass("is-active");
  });
};

export default mobileMenu;
