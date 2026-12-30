/* =========================================================
   کتاب‌مارکت | فارسی‌سازی اعداد نمایشی و ستاره قرمز فیلدهای الزامی
   ========================================================= */
(function () {
    'use strict';

    var faMap = {
        '0': '۰',
        '1': '۱',
        '2': '۲',
        '3': '۳',
        '4': '۴',
        '5': '۵',
        '6': '۶',
        '7': '۷',
        '8': '۸',
        '9': '۹'
    };

    var skipTags = {
        SCRIPT: true,
        STYLE: true,
        NOSCRIPT: true,
        TEXTAREA: true,
        INPUT: true,
        CODE: true,
        PRE: true
    };

    function toPersianDigits(text) {
        return text.replace(/[0-9]/g, function (digit) {
            return faMap[digit];
        });
    }

    function convertTextNode(node) {
        if (!node || !node.nodeValue || !/[0-9]/.test(node.nodeValue)) {
            return;
        }

        var parent = node.parentNode;
        if (parent && parent.nodeType === 1) {
            var tag = parent.tagName;
            if (skipTags[tag] || parent.classList.contains('no-fa-digits')) {
                return;
            }
        }

        node.nodeValue = toPersianDigits(node.nodeValue);
    }

    function convertDigits(root) {
        if (!root) {
            return;
        }

        if (root.nodeType === 3) {
            convertTextNode(root);
            return;
        }

        if (root.nodeType !== 1 && root.nodeType !== 9 && root.nodeType !== 11) {
            return;
        }

        if (root.nodeType === 1 && (skipTags[root.tagName] || root.classList.contains('no-fa-digits'))) {
            return;
        }

        var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
        var nodes = [];
        var current;

        while ((current = walker.nextNode())) {
            nodes.push(current);
        }

        nodes.forEach(convertTextNode);
    }

    function wrapRequiredStars(root) {
        if (!root || root.nodeType !== 1 && root.nodeType !== 9 && root.nodeType !== 11) {
            return;
        }

        var labels = [];
        if (root.nodeType === 1 && root.matches && root.matches('label')) {
            labels.push(root);
        }
        if (root.querySelectorAll) {
            root.querySelectorAll('label').forEach(function (label) {
                labels.push(label);
            });
        }

        labels.forEach(function (label) {
            var walker = document.createTreeWalker(label, NodeFilter.SHOW_TEXT, null);
            var textNodes = [];
            var current;

            while ((current = walker.nextNode())) {
                if (current.nodeValue && current.nodeValue.indexOf('*') !== -1) {
                    var parent = current.parentNode;
                    if (!parent || !parent.classList || !parent.classList.contains('required-star')) {
                        textNodes.push(current);
                    }
                }
            }

            textNodes.forEach(function (node) {
                var parts = node.nodeValue.split('*');
                if (parts.length < 2) {
                    return;
                }

                var fragment = document.createDocumentFragment();

                parts.forEach(function (part, index) {
                    if (part) {
                        fragment.appendChild(document.createTextNode(part));
                    }
                    if (index < parts.length - 1) {
                        var star = document.createElement('span');
                        star.className = 'required-star';
                        star.textContent = '*';
                        fragment.appendChild(star);
                    }
                });

                node.parentNode.replaceChild(fragment, node);
            });
        });
    }

    function enhance(root) {
        convertDigits(root || document.body);
        wrapRequiredStars(root || document.body);
    }

    function init() {
        if (!document.body) {
            return;
        }

        enhance(document.body);

        if (window.MutationObserver) {
            var observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    if (mutation.type === 'characterData') {
                        convertTextNode(mutation.target);
                    } else if (mutation.type === 'childList') {
                        mutation.addedNodes.forEach(function (node) {
                            if (node.nodeType === 3) {
                                convertTextNode(node);
                            } else if (node.nodeType === 1) {
                                enhance(node);
                            }
                        });
                    }
                });
            });

            observer.observe(document.body, {
                childList: true,
                subtree: true,
                characterData: true
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
