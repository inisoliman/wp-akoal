jQuery(document).ready(function ($) {
    
    // Open Modal (Hybrid: prevent link navigation if JS is active)
    window.akoalOpenFather = function(event, name, imgUrl, permalink) {
        if (event) {
            event.preventDefault();
        }

        // Optional: Update URL without reloading (History API)
        if (permalink && history.pushState) {
            history.pushState({father: name}, name, permalink);
        }

        var modal = $('#akoal-modal');
        var modalImg = $('#akoal-modal-img');
        var modalTitle = $('#akoal-modal-title');
        var quotesList = $('#akoal-quotes-list');

        modal.css('display', 'flex').hide().fadeIn(300); // Flex for centering
        modalImg.attr('src', imgUrl);
        modalTitle.text(name);
        quotesList.html('<div class="akoal-loader">جاري التحميل...</div>');

        // AJAX Request
        $.ajax({
            url: akoal_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'get_father_quotes',
                father_name: name
            },
            success: function(response) {
                if (response.success) {
                    quotesList.html(response.data.html);
                } else {
                    quotesList.html('<p>حدث خطأ أثناء تحميل الأقوال.</p>');
                }
            },
            error: function() {
                quotesList.html('<p>حدث خطأ في الاتصال.</p>');
            }
        });
    };

    // Handle Back Button to close modal if opened via history
    window.onpopstate = function(event) {
        if ($('#akoal-modal').is(':visible')) {
             $('#akoal-modal').fadeOut();
        }
    };

    // Close Modal
    window.akoalCloseModal = function() {
        $('#akoal-modal').fadeOut();
        // Revert URL if supported
        if (history.pushState) {
            // This is a bit tricky, ideally we go back, but for now we just close
            // history.back(); 
        }
    };

    // Close Modal on outside click
    $(window).click(function(event) {
        if (event.target.id == 'akoal-modal') {
            akoalCloseModal();
        }
    });

    // Copy Quote with Attribution
    window.akoalCopyQuote = function(btn) {
        var quote = $(btn).data('quote');
        var author = $(btn).data('author');
        var link = $(btn).data('link');
        
        var textToCopy = '"' + quote + '"\n\n- ' + author + '\n' + link;

        navigator.clipboard.writeText(textToCopy).then(function() {
            var originalText = $(btn).text();
            $(btn).text('تم النسخ!');
            $(btn).addClass('copied');
            setTimeout(function() {
                $(btn).text(originalText);
                $(btn).removeClass('copied');
            }, 2000);
        }, function(err) {
            console.error('Async: Could not copy text: ', err);
        });
    };

    // Generate Image
    window.akoalGenerateImage = function(btn) {
        var quote = $(btn).data('quote');
        var author = $(btn).data('author');
        var img = $(btn).data('img');
        var site = $(btn).data('site');

        // Check if modal exists, if not create it
        if ($('#akoal-img-modal').length === 0) {
            $('body').append(`
                <div id="akoal-img-modal" style="display:none;">
                    <div id="akoal-img-preview-container">
                        <img id="akoal-img-preview" src="" alt="Preview">
                    </div>
                    <div class="akoal-img-actions">
                        <button id="akoal-download-btn" class="akoal-action-btn akoal-download-btn">
                            ⬇️ تحميل
                        </button>
                        <button id="akoal-copy-img-btn" class="akoal-action-btn" style="background-color:#3498db; color:white;">
                            📋 نسخ الصورة
                        </button>
                        <button id="akoal-close-preview-btn" class="akoal-action-btn akoal-close-preview-btn">
                            ❌ إغلاق
                        </button>
                    </div>
                </div>
            `);
            
            // Events for new modal
            $('#akoal-close-preview-btn, #akoal-img-modal').on('click', function(e) {
                if (e.target === this || e.target.id === 'akoal-close-preview-btn') {
                    $('#akoal-img-modal').fadeOut();
                }
            });
        }

        var outputContainer = $('#akoal-img-modal');
        var previewImg = $('#akoal-img-preview');
        var downloadBtn = $('#akoal-download-btn');
        var copyImgBtn = $('#akoal-copy-img-btn');

        // Create hidden container for rendering
        var container = $('<div id="akoal-img-gen" style="position:fixed; top:-9999px; left:-9999px; width:1080px; height:1080px; background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); display:flex; flex-direction:column; justify-content:center; align-items:center; padding:80px; box-sizing:border-box; color:white; font-family: Cairo, sans-serif; text-align:center;"></div>');
        
        // Content
        var html = `
            <div style="border: 10px solid rgba(255,255,255,0.15); padding: 60px; border-radius: 40px; background: rgba(0,0,0,0.1); width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; box-sizing: border-box;">
                <img src="${img}" style="width: 250px; height: 250px; border-radius: 50%; border: 8px solid white; box-shadow: 0 10px 30px rgba(0,0,0,0.3); margin-bottom: 50px; object-fit: cover;">
                <h1 style="font-size: 52px; margin: 0 0 40px; color: #fff; text-shadow: 0 4px 8px rgba(0,0,0,0.3); font-weight:700;">${author}</h1>
                <p style="font-size: 40px; line-height: 1.6; font-weight:400; margin: 0 0 60px; width: 90%; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">"${quote}"</p>
                <div style="margin-top: auto; font-size: 24px; opacity: 0.8; letter-spacing: 2px; text-transform: uppercase;">${site}</div>
            </div>
        `;
        
        container.html(html);
        $('body').append(container);

        var originalBtnText = $(btn).html();
        $(btn).html('⏳ جاري المعالجة...');

        html2canvas(container[0], {
            useCORS: true, 
            scale: 1, // High res
            fontLoadingTimeout: 5000 // Wait for fonts
        }).then(function(canvas) {
            var imgData = canvas.toDataURL("image/png");
            previewImg.attr('src', imgData);
            
            // Show Modal
            outputContainer.css('display', 'flex').hide().fadeIn();
            
            // Setup Download
            downloadBtn.off('click').on('click', function() {
                var link = document.createElement('a');
                link.download = 'quote-' + Date.now() + '.png';
                link.href = imgData;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });

            // Setup Copy Image
            copyImgBtn.off('click').on('click', function() {
                canvas.toBlob(function(blob) {
                    try {
                        var item = new ClipboardItem({ "image/png": blob });
                        navigator.clipboard.write([item]).then(function() {
                            var originalText = copyImgBtn.text();
                            copyImgBtn.text('✅ تم النسخ');
                            setTimeout(function() { copyImgBtn.text(originalText); }, 2000);
                        }, function(err) {
                            console.error('Copy Image Error:', err);
                            alert('فشل نسخ الصورة، الرجاء استخدام التحميل.');
                        });
                    } catch (err) {
                        console.error('Clipboard Item Error:', err);
                        alert('متصفحك لا يدعم نسخ الصور مباشرة.');
                    }
                });
            });
            
            // Cleanup and Reset Button
            container.remove();
            $(btn).html(originalBtnText);

        }).catch(function(err) {
            console.error('Image Gen Error:', err);
            $(btn).html('❌ خطأ');
            container.remove();
            setTimeout(function() { $(btn).html(originalBtnText); }, 2000);
        });
    };

});
