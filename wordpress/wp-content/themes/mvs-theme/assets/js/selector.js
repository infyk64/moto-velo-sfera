(function(){
  var brandSelect = document.getElementById('mvs-brand') || document.getElementById('brand');
  var modelSelect = document.getElementById('mvs-model') || document.getElementById('model');
  var yearSelect = document.getElementById('mvs-year') || document.getElementById('year');

  if (!brandSelect || !modelSelect || !yearSelect) return;

  var mvsData = window.mvsData || { brands: [], models: {}, years: {} };

  function resetSelect(select, placeholder, disabled){
    select.innerHTML = '<option value="">' + placeholder + '</option>';
    select.disabled = disabled;
  }

  function fillSelect(select, items, placeholder){
    select.innerHTML = '<option value="">' + placeholder + '</option>';
    items.forEach(function(item){
      var opt = document.createElement('option');
      opt.value = item;
      opt.textContent = item;
      select.appendChild(opt);
    });
    select.disabled = false;
  }

  if (mvsData.brands.length) {
    fillSelect(brandSelect, mvsData.brands, 'Выберите марку');
  }

  brandSelect.addEventListener('change', function(){
    var brand = this.value;
    resetSelect(modelSelect, 'Сначала выберите марку', true);
    resetSelect(yearSelect, 'Сначала выберите модель', true);
    if (!brand) return;
    var models = mvsData.models[brand] || [];
    if (models.length) {
      fillSelect(modelSelect, models, 'Выберите модель');
    } else {
      modelSelect.disabled = false;
    }
  });

  modelSelect.addEventListener('change', function(){
    var brand = brandSelect.value;
    var model = this.value;
    resetSelect(yearSelect, 'Сначала выберите модель', true);
    if (!model) return;
    var yearsObj = mvsData.years[brand + '|' + model] || {};
    var years = Object.values(yearsObj);
    if (years.length) {
      fillSelect(yearSelect, years, 'Выберите год');
    } else {
      yearSelect.disabled = false;
    }
  });

  var form = document.getElementById('mvs-selector-form');
  if (form) {
    form.addEventListener('submit', function(e){
      var brand = brandSelect.value;
      var model = modelSelect.value;
      var year = yearSelect.value;
      if (!brand && !model && !year) {
        e.preventDefault();
        return;
      }
    });
  }
})();

// Мобильное меню (гамбургер)
(function(){
  var toggle = document.querySelector('.mvs-menu-toggle');
  var mobileNav = document.querySelector('.mvs-nav-mobile');
  if (!toggle || !mobileNav) return;
  toggle.setAttribute('aria-controls', 'mvs-nav-mobile');
  mobileNav.id = mobileNav.id || 'mvs-nav-mobile';

  function setOpen(open){
    mobileNav.classList.toggle('open', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    mobileNav.querySelectorAll('a').forEach(function(link){
      link.setAttribute('tabindex', open ? '0' : '-1');
    });
    if (open) {
      var firstLink = mobileNav.querySelector('a');
      if (firstLink) firstLink.focus();
    } else {
      toggle.focus();
    }
  }

  setOpen(false);

  toggle.addEventListener('click', function(){
    var isOpen = mobileNav.classList.contains('open');
    setOpen(!isOpen);
  });

  mobileNav.querySelectorAll('a').forEach(function(link){
    link.addEventListener('click', function(){
      setOpen(false);
    });
  });

  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape' && mobileNav.classList.contains('open')) {
      setOpen(false);
    }
  });

  document.addEventListener('click', function(e){
    if (mobileNav.classList.contains('open') && !mobileNav.contains(e.target) && !toggle.contains(e.target)) {
      setOpen(false);
    }
  });
})();

// Галерея товара — переключение фото, lightbox, сенсорное управление
(function(){
  var mainImg = document.querySelector('.mvs-product-gallery__image img');
  var thumbnails = document.querySelectorAll('.mvs-single-product__gallery__thumbnail');
  var lightbox = document.getElementById('mvs-product-lightbox');
  var lightboxImg = document.querySelector('.mvs-product-lightbox__image');
  var closeBtn = document.querySelector('.mvs-product-lightbox__close');

  if (!mainImg && !thumbnails.length && !lightbox) return;

  // Переключение основного фото по клику на миниатюру (БЕЗ lightbox)
  thumbnails.forEach(function(thumb){
    thumb.addEventListener('click', function(){
      var fullUrl = this.querySelector('img').getAttribute('data-full');
      var mvsUrl = this.querySelector('img').getAttribute('data-mvs-single');
      if (mainImg && mvsUrl) {
        mainImg.src = mvsUrl;
      }
      thumbnails.forEach(function(t){ t.classList.remove('mvs-active'); });
      this.classList.add('mvs-active');
      var mainLink = mainImg ? mainImg.closest('a') : null;
      if (mainLink && fullUrl) {
        mainLink.href = fullUrl;
      }
    });
  });

  // Открытие lightbox по клику на основное фото
  if (mainImg) {
    var mainLink = mainImg.closest('a');
    if (mainLink) {
      mainLink.addEventListener('click', function(e){
        e.preventDefault();
        if (lightbox && lightboxImg) {
          var activeThumb = document.querySelector('.mvs-single-product__gallery__thumbnail.mvs-active');
          var fullUrl = activeThumb ? activeThumb.querySelector('img').getAttribute('data-full') : mainLink.href;
          lightboxImg.src = fullUrl || mainLink.href;
          lightbox.classList.add('open');
          lightbox.setAttribute('aria-hidden', 'false');
          document.body.style.overflow = 'hidden';
        }
      });
    }
  }

  // Закрыть lightbox
  function closeLightbox(){
    if (lightbox) {
      lightbox.classList.remove('open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }
  }
  if (closeBtn) {
    closeBtn.addEventListener('click', closeLightbox);
  }
  if (lightbox) {
    lightbox.addEventListener('click', function(e){
      if (e.target === lightbox) closeLightbox();
    });
  }
  // Закрыть по Esc
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') closeLightbox();
  });

  // Сенсорное управление (swipe по основному фото)
  var galleryMain = document.querySelector('.mvs-single-product__gallery__main');
  if (galleryMain) {
    var startX = 0, startY = 0, endX = 0, endY = 0;
    galleryMain.addEventListener('touchstart', function(e){
      startX = e.changedTouches[0].screenX;
      startY = e.changedTouches[0].screenY;
    }, {passive: true});
    galleryMain.addEventListener('touchend', function(e){
      endX = e.changedTouches[0].screenX;
      endY = e.changedTouches[0].screenY;
      var diffX = startX - endX;
      var diffY = startY - endY;
      // swipe влево/вправо — переключить фото (если есть следующая миниатюра)
      if (Math.abs(diffX) > 50 && Math.abs(diffX) > Math.abs(diffY)) {
        if (diffX > 0) {
          // влево — следующая миниатюра
          var active = document.querySelector('.mvs-single-product__gallery__thumbnail.mvs-active');
          if (active) {
            var next = active.nextElementSibling;
            if (next) next.click();
            else thumbnails[0].click();
          }
        } else {
          // вправо — предыдущая миниатюра
          var active = document.querySelector('.mvs-single-product__gallery__thumbnail.mvs-active');
          if (active) {
            var prev = active.previousElementSibling;
            if (prev) prev.click();
            else thumbnails[thumbnails.length - 1].click();
          }
        }
      }
    }, {passive: true});
  }
})();

// Автоподстановка товара в форму заявки
(function(){
  var buttons = document.querySelectorAll('a[data-mvs-product]');
  var interestField = document.getElementById('mvs-interest');
  var formSection = document.getElementById('mvs-form') ? document.getElementById('mvs-form').closest('.mvs-form-block') : null;

  if (!buttons.length || !interestField) return;

  buttons.forEach(function(btn){
    btn.addEventListener('click', function(e){
      e.preventDefault();
      var productName = this.getAttribute('data-mvs-product');
      if (productName) {
        interestField.value = productName;
      }
      // Прокрутка к форме, если она есть на странице
      if (formSection) {
        formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
})();
