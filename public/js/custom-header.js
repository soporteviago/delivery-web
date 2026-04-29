document.activeElement.blur();
// function OpenSidebar() {
//   $("#Sidebar").sidebar("setting", "transition", "overlay").sidebar("toggle");
// }

function SendSearch() {
   var val = document.getElementById("search").value;
   if (val.length > 2) document.getElementById("form-search").submit();
 }
 
 function UpdateOrderTemp() {
   $.ajax({
     url: "/src/ajax/carrito.php",
     success: function (result) {
       $("#items-in-cart").html(result);
     },
   });
 }
 
 //le agregue /aqupe_copia
 
 function AddToCart(id) {
   $.ajax({
     method: "POST",
     url: "/php_code/code-request.php",
     data: { requestItemId: id }
   }).done(function (res) {
     var dataRes = JSON.parse(res);
     if (dataRes.length > 0) {
       var data = dataRes;
       $(".itemModalTitle").html(data[0]["titulo"]);
       $(".itemModalImage").attr("src", "/data/image/" + data[0]["img"]);
       $(".itemModalDescription").text(data[0]["descripcion"]);
       $("#cantidad").val("1");
       $(".itemModal").attr("id", data[0]["idProducto"]);
       $(".itemModalAfiliado").html(data[0]["afiliado"]);
       $(".itemModalPrice").html('<b>Precio: </b> ' + data[0]["precioUnitario"]);
       $("#precioUnitarioModal").val(data[0]["precioUnitario"]);
       $(".itemModalTotal").html('<b>Total : </b> ' + data[0]["precioUnitario"]);
       $("#total").val(data[0]["precioUnitario"]);
       $('.ui.longer.modal').modal('show');
     }
   });
 }
 
 
 
 
 
 /* Header fijo que se oculta y aparece */
 var header = $('#mainHeader');
 var didScroll;
 var lastScrollTop = 0;
 var delta = 0;
 var navbarHeight = header.outerHeight();
 
 $(window).scroll(function (event) {
   didScroll = true;
   // console.log(header)
 });
 
 setInterval(function () {
   if (didScroll) {
     hasScrolled();
     didScroll = false;
   }
 }, 200); /* 0.2 segundos */
 
 function hasScrolled() {
   var st = $(this).scrollTop();
 
   // Make sure they scroll more than delta
   if (Math.abs(lastScrollTop - st) <= delta)
     return;
 
   // If they scrolled down and are past the navbar, add class .nav-up.
   // This is necessary so you never see what is "behind" the navbar.
   if (st > lastScrollTop && st > navbarHeight) {
     // Scroll Down
     header.removeClass('nav-down').addClass('nav-up');
 
   } else {
     // Scroll Up
     //console.log(st, $(window).height(), 'deberia ser mayor que', $(document).height(), navbarHeight)
 
     if (st < $(document).height()) {
       header.removeClass('nav-up').addClass('nav-down');
     }
   }
 
   lastScrollTop = st;
 }
 
 
 /* botones y funciones open close */
 $(document).ready(function () {
 
   var MobileMenu = new MobileNav({
     initElem: "nav",
     menuTitle: "AQUPE",
   });
 
 
 
   var jsNavToggle = $('.nav-open');
   var btnCloseNav = $('.nav-close');
   var body = $('body');
   // var navContainer = $('.nav-wrapper');
   var navContainer = $('.nav-container');
 
 
 
   jsNavToggle.click(openNav);
   btnCloseNav.click(closeNav);
   $('.overlay').click(closeNav);
 
 
   function openNav(e) {
     console.log('nav is opening')
     jsNavToggle.attr('aria-expanded', 'true');
     // navContainer.toggleClass('slide-on-top st-menu-is-open');
     navContainer.addClass('nav-slided-on-top');
     $('body').addClass('no-scroll');
     //deshabilitar los eventos de puntero en los elementos que no son parte o el mainNav o el overlay
     //console.log(navContainer)
     // $('body *').not(navContainer).css('pointer-events', 'none');
     // $('body *').not('.header, .nav-wrapper *').css('pointer-events', 'none');
   }
 
 
   function closeNav(e) {
     console.log('nav closing');
     jsNavToggle.attr('aria-expanded', 'false');
     // navContainer.toggleClass('slide-on-top st-menu-is-open');
     navContainer.removeClass('nav-slided-on-top');
     // e.stopPropagation();
     $('body').removeClass('no-scroll');
     // $('body *').not(navContainer).css('pointer-events', 'auto');
 
   }
 });
 
 
 
 /* Header con categorias deslizables */
 
 (function ($) {
   this.MobileNav = function () {
     this.curItem,
       this.curLevel = 0,
       this.transitionEnd = _getTransitionEndEventName();
 
     // objeto con valores predeterminados para las opciones del menú. Estos valores se utilizan en caso de que no se proporcionen opciones personalizadas al inicializar el objeto MobileNav
     var defaults = {
       initElem: "nav>ul>li", /* nav? */
       menuTitle: "Menu"
     }
     //console.log(defaults)
 
     // Check if MobileNav was initialized with some options and assign them to the "defaults"
     if (arguments[0] && typeof arguments[0] === "object") {
       this.options = extendDefaults(defaults, arguments[0]);
       //console.log('this.options:', this.options)
     }
 
     // Add to the "defaults" ONLY if the key is already in the "defaults"
     function extendDefaults(source, extender) {
       for (option in extender) {
         if (source.hasOwnProperty(option)) {
           source[option] = extender[option];
         }
       }
     }
 
 
     MobileNav.prototype.getCurrentItem = function () {
       return this.curItem;
     };
 
     MobileNav.prototype.setMenuTitle = function (title) {
       defaults.menuTitle = title;
       _updateMenuTitle(this);
       return title;
     };
 
     // Init is an anonymous IIFE
     (function (MobileNav) {
       var initElem = ($(defaults.initElem).length) ? $(defaults.initElem) : false;
 
       if (initElem) {
         defaults.initElem = initElem;
         //console.log('defaults.initElem:', defaults.initElem);
 
         _clickHandlers(MobileNav);
         _updateMenuTitle(MobileNav);
       } else {
         console.log(defaults.initElem + "el elemento no existe");
       }
     }(this));
 
     function _getTransitionEndEventName() {
       var i,
         undefined,
         el = document.createElement('div'),
         transitions = {
           'transition': 'transitionend',
           'OTransition': 'otransitionend', // oTransitionEnd in very old Opera
           'MozTransition': 'transitionend',
           'WebkitTransition': 'webkitTransitionEnd'
         };
 
       for (i in transitions) {
         if (transitions.hasOwnProperty(i) && el.style[i] !== undefined) {
           return transitions[i];
         }
       }
     };
 
     function _clickHandlers(menu) {
       defaults.initElem.on('click', '.has-dropdown > a', function (e) {
         e.preventDefault();
         menu.curItem = $(this).parent();
         _updateActiveMenu(menu);
       });
 
       defaults.initElem.on('click', '.nav-cabecera', function () {
         _updateActiveMenu(menu, 'back');
       });
     };
 
     function _updateActiveMenu(menu, direction) {
       _slideMenu(menu, direction);
       // if(menu.curItem){
       if (direction === "back") {
 
         menu.curItem.removeClass('nav-dropdown-open nav-dropdown-active');
         menu.curItem = menu.curItem.parent().closest('li');
         menu.curItem.addClass('nav-dropdown-open nav-dropdown-active');
         _updateMenuTitle(menu);
       } else {
         menu.curItem.addClass('nav-dropdown-open nav-dropdown-active');
         _updateMenuTitle(menu);
       }
       // }
     };
 
     // Update main menu title to be the text of the clicked menu item
     function _updateMenuTitle(menu) {
       var title = defaults.menuTitle;
       if (menu.curLevel > 0) {
         title = menu.curItem.children('a').text();
         defaults.initElem.find('.nav-cabecera').addClass('back-visible');
       } else {
         defaults.initElem.find('.nav-cabecera').removeClass('back-visible');
       }
       $('.nav-title').text(title);
     };
 
     // Slide the main menu based on current menu depth
     function _slideMenu(menu, direction) {
       if (direction === "back") {
         menu.curLevel = (menu.curLevel > 0) ? menu.curLevel - 1 : 0;
       } else {
         menu.curLevel += 1;
       }
 
       $('.desplazable').css({
         "transform": "translateX(-" + (menu.curLevel * 100) + "%)"
       });
 
     };
   }
 }(jQuery));
 