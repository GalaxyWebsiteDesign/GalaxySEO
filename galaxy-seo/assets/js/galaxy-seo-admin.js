jQuery(document).ready(function($) {
    var seoAnalyzer = {
        init: function() {
            this.bindEvents();
            this.updateAllCounters();
            this.calculateScore();
        },

        bindEvents: function() {
            $('#galaxy_seo_title').on('input', this.updateTitleCounter.bind(this));
            $('#galaxy_seo_description').on('input', this.updateDescriptionCounter.bind(this));
            
            $('#galaxy_seo_focus_keyword, #galaxy_seo_title, #galaxy_seo_description').on('input', 
                this.debounce(this.calculateScore.bind(this), 500)
            );

            if (typeof tinymce !== 'undefined') {
                tinymce.on('AddEditor', function(e) {
                    e.editor.on('input change', this.debounce(this.calculateScore.bind(this), 500));
                }.bind(this));
            }

            $('#content').on('input', this.debounce(this.calculateScore.bind(this), 500));
        },

        updateTitleCounter: function() {
            var title = $('#galaxy_seo_title').val();
            var count = title.length;
            var $counter = $('#galaxy_seo_title_count');
            var $preview = $('#galaxy_seo_title_preview');
            
            $counter.text(count);
            $preview.text(title || $('#galaxy_seo_title').attr('placeholder'));
            
            if (count >= 50 && count <= 60) {
                $counter.css('color', '#4CAF50');
            } else if (count > 60 && count <= 70) {
                $counter.css('color', '#FF9800');
            } else {
                $counter.css('color', '#f44336');
            }
        },

        updateDescriptionCounter: function() {
            var description = $('#galaxy_seo_description').val();
            var count = description.length;
            var $counter = $('#galaxy_seo_description_count');
            var $preview = $('#galaxy_seo_description_preview');
            
            $counter.text(count);
            $preview.text(description || 'Enter a meta description...');
            
            if (count >= 150 && count <= 160) {
                $counter.css('color', '#4CAF50');
            } else if (count > 160 && count <= 200) {
                $counter.css('color', '#FF9800');
            } else {
                $counter.css('color', '#f44336');
            }
        },

        updateAllCounters: function() {
            this.updateTitleCounter();
            this.updateDescriptionCounter();
        },

        getContent: function() {
            if (typeof tinymce !== 'undefined' && tinymce.get('content')) {
                return tinymce.get('content').getContent();
            }
            return $('#content').val() || '';
        },
        
        getContentText: function() {
            if (typeof tinymce !== 'undefined' && tinymce.get('content')) {
                return tinymce.get('content').getContent({format: 'text'});
            }
            var content = $('#content').val() || '';
            return $('<div>').html(content).text();
        },

        calculateScore: function() {
            var checks = {
                keyword_in_title: false,
                keyword_in_description: false,
                keyword_in_content: false,
                title_length: false,
                description_length: false,
                content_length: false,
                has_images: false,
                image_alt_tags: false,
                internal_links: false,
                external_links: false
            };

            var focusKeyword = $('#galaxy_seo_focus_keyword').val().toLowerCase().trim();
            var seoTitle = ($('#galaxy_seo_title').val() || $('#galaxy_seo_title').attr('placeholder')).toLowerCase();
            var seoDescription = $('#galaxy_seo_description').val().toLowerCase();
            var contentText = this.getContentText().toLowerCase();
            var contentHTML = this.getContent();

            if (focusKeyword) {
                checks.keyword_in_title = seoTitle.indexOf(focusKeyword) !== -1;
                checks.keyword_in_description = seoDescription.indexOf(focusKeyword) !== -1;
                checks.keyword_in_content = contentText.indexOf(focusKeyword) !== -1;
            }

            var titleLength = $('#galaxy_seo_title').val().length;
            checks.title_length = titleLength >= 50 && titleLength <= 60;

            var descriptionLength = $('#galaxy_seo_description').val().length;
            checks.description_length = descriptionLength >= 150 && descriptionLength <= 160;

            var wordCount = contentText.trim().split(/\s+/).length;
            checks.content_length = wordCount >= 300;

            checks.has_images = contentHTML.indexOf('<img') !== -1;
            
            var imageMatches = contentHTML.match(/<img[^>]+>/g);
            if (imageMatches) {
                var imagesWithAlt = contentHTML.match(/<img[^>]+alt=["'][^"']*["'][^>]*>/g);
                checks.image_alt_tags = imagesWithAlt && imagesWithAlt.length === imageMatches.length;
            } else {
                checks.image_alt_tags = true;
            }

            checks.internal_links = (contentHTML.match(/<a[^>]+href=["'][^"']*["'][^>]*>/g) || []).length > 0;
            checks.external_links = (contentHTML.match(/<a[^>]+href=["']http[^"']*["'][^>]*>/g) || []).length > 0;

            this.updateChecklist(checks);
            this.updateScore(checks);
        },

        updateChecklist: function(checks) {
            $.each(checks, function(checkName, passed) {
                var $check = $('[data-check="' + checkName + '"]');
                var $status = $check.find('.status');
                
                if (passed) {
                    $status.removeClass('pending failed').addClass('passed').text('✓');
                    $check.css('color', '#4CAF50');
                } else {
                    $status.removeClass('pending passed').addClass('failed').text('✗');
                    $check.css('color', '#f44336');
                }
            });
        },

        updateScore: function(checks) {
            var totalChecks = Object.keys(checks).length;
            var passedChecks = 0;

            $.each(checks, function(checkName, passed) {
                if (passed) passedChecks++;
            });

            var score = Math.round((passedChecks / totalChecks) * 100);
            
            var $scoreCircle = $('.galaxy-seo-score-circle');
            var $scoreNumber = $('.galaxy-seo-score-number');
            var $scoreProgress = $('.galaxy-seo-score-progress');
            var $scoreMessage = $('.galaxy-seo-score-message');

            $scoreNumber.text(score);
            $scoreCircle.attr('data-score', score);

            var circumference = 2 * Math.PI * 50;
            var offset = circumference - (score / 100) * circumference;
            $scoreProgress.css('stroke-dashoffset', offset);

            if (score >= 80) {
                $scoreProgress.css('stroke', '#4CAF50');
                $scoreMessage.text('Excellent! Your content is well optimized for SEO.');
            } else if (score >= 60) {
                $scoreProgress.css('stroke', '#FF9800');
                $scoreMessage.text('Good progress! A few more improvements will boost your SEO.');
            } else if (score >= 40) {
                $scoreProgress.css('stroke', '#FFC107');
                $scoreMessage.text('Needs work. Focus on the failed checks to improve your score.');
            } else {
                $scoreProgress.css('stroke', '#f44336');
                $scoreMessage.text('Poor SEO. Address the issues below to improve your ranking potential.');
            }
        },

        debounce: function(func, wait) {
            var timeout;
            return function() {
                var context = this, args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(function() {
                    func.apply(context, args);
                }, wait);
            };
        }
    };

    seoAnalyzer.init();
});
