import { createApp } from 'vue';
import EventsList from './components/EventsList.vue';
import ClickOutside from './helpers/ClickOutsideDirective.js';
import VueLazyload from 'vue-lazyload';

// ===== EventsList (как было) =====
function mountEventsList() {
  const element = document.querySelector('#events-list');
  if (!element) {
    return;
  }

  const app = createApp({
    template: '<EventsList/>',
    components: {
      EventsList
    }
  });

  app.directive('click-outside', ClickOutside);

  app.use(VueLazyload, {
    preLoad: 1.3,
    attempt: 1,
    observer: true,
    observerOptions: {
      rootMargin: '0px',
      threshold: 0.1
    }
  });

  app.mount(element);
}

// ===== Slider =====
function mountAllSliders() {
  const sliderElements = document.querySelectorAll('.art-slider');
  if (!sliderElements.length) {
    return;
  }

  sliderElements.forEach((element) => {
    const templateId = element.dataset.sliderTemplateId;
    const itemJson = element.dataset.item;

    if (!templateId || !itemJson) {
      return;
    }

    const templateElement = document.getElementById(templateId);
    if (!templateElement) {
      console.warn('Slider template not found:', templateId);
      return;
    }

    const templateHtml = templateElement.innerHTML;


    const SliderComponent = {
      template: templateHtml,
      data() {
        return {
          item: JSON.parse(itemJson),
          activeImage: 0
        };
      },
      methods: {
        showPicture(index) {
          this.activeImage = index;
        }
      }
    };

    createApp(SliderComponent).mount(element);
  });
}

// ===== Старт всего Vue =====
document.addEventListener('DOMContentLoaded', () => {
  mountEventsList();
  mountAllSliders();
});
