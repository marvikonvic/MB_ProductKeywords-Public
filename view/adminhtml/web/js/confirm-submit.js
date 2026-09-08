define([
    'jquery',
    'Magento_Ui/js/modal/confirm'
], function ($, confirm) {
    'use strict';

    return function (config, element) {
        var pending = false;

        $(element).on('submit', function (event) {
            event.preventDefault();

            if (pending) {
                return;
            }

            pending = true;
            confirm({
                content: $('<div>').text(config.message).html(),
                actions: {
                    confirm: function () {
                        HTMLFormElement.prototype.submit.call(element);
                    },
                    always: function () {
                        pending = false;
                    }
                }
            });
        });
    };
});
