import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

import $ from 'jquery';
window.$ = window.jQuery = $;

import 'jquery-mask-plugin';

$(function () {
    $('.money').mask('000.000.000,00', {reverse: true});
});
