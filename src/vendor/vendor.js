import Offcanvas from 'bootstrap/js/dist/offcanvas';
import Modal from 'bootstrap/js/dist/modal';
import Collapse from 'bootstrap/js/dist/collapse';
import Tab from 'bootstrap/js/dist/tab';
import Swiper from 'swiper';
import { A11y, EffectFade, Navigation, Thumbs } from 'swiper/modules';

Object.assign(window, { Offcanvas, Modal, Collapse, Tab, Swiper, SwiperModules: { A11y, EffectFade, Navigation, Thumbs } });
