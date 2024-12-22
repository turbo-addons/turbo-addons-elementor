// jQuery(window).on('elementor:init', function () {
//     if (typeof elementor === 'undefined') {
//         return;
//     }

//     // Modify the Add Section Template
//     const templateAddSection = jQuery('#tmpl-elementor-add-section');

//     if (templateAddSection.length > 0) {
//         let oldTemplateButton = templateAddSection.html();

//         // Add custom button for Turbo Addons
//         const customButton = `
//             <div class="elementor-add-section-area-button elementor-turbo-addons-template-button" title="Turbo Addons">
//                 <img src="${tradAddonsData.iconURL}" alt="Turbo Addons" style="width: 24px; height: 24px;" />
//             </div>
//         `;

//         // Inject the custom button
//         oldTemplateButton = oldTemplateButton.replace(
//             '<div class="elementor-add-section-drag-title',
//             customButton + '<div class="elementor-add-section-drag-title'
//         );

//         templateAddSection.html(oldTemplateButton);
//     }

//     // Handle Preview Loaded Event
//     elementor.on('preview:loaded', function () {
//         jQuery(elementor.$previewContents[0].body).on(
//             'click',
//             '.elementor-turbo-addons-template-button',
//             function (event) {
//                 // event.preventDefault();
//                 $e.route( 'library/templates/my-templates' );
//                 // Debugging: Show an alert
//                 // alert('Turbo Addons Template Button Clicked!');
//             }
//         );
//     });
// });

jQuery(window).on('elementor:init', function () {
    if (typeof elementor === 'undefined') {
        return;
    }
    let turboAddonsModal;
    console.log('Plugin URL:', tradAddonsData.pluginURL); // Debug plugin URL

    // Modify the Add Section Template
    const templateAddSection = jQuery('#tmpl-elementor-add-section');

    if (templateAddSection.length > 0) {
        let oldTemplateButton = templateAddSection.html();

        // Add custom button for Turbo Addons
        const customButton = `
            <div class="elementor-add-section-area-button elementor-turbo-addons-template-button" title="Turbo Addons">
                <img src="${tradAddonsData.iconURL}" alt="Turbo Addons" style="width: 24px; height: 24px;" />
            </div>
        `;

        // Inject the custom button
        oldTemplateButton = oldTemplateButton.replace(
            '<div class="elementor-add-section-drag-title',
            customButton + '<div class="elementor-add-section-drag-title'
        );

        templateAddSection.html(oldTemplateButton);
    }
    // Handle Preview Loaded Event
    elementor.on('preview:loaded', function () {
        jQuery(elementor.$previewContents[0].body).on(
            'click',
            '.elementor-turbo-addons-template-button',
            function (event) {
                event.preventDefault();

                // Show the modal
                const modalContent = `
                <div class="template-library">
                    <!-- Header Section -->
                    <div class="template-library-header">
                        <button class="template-close-button" title="Close">&times;</button> <!-- Close Button -->
                        <h2 class="template-library-title">Library</h2>
                    </div>
                    
                    <!-- Tab Navigation -->
                    <div class="template-tabs">
                        <button class="template-tab-button active" data-category="blocks">Blocks</button>
                        <button class="template-tab-button" data-category="pages">Pages</button>
                    </div>
            
                    <!-- Controls -->
                    <div class="template-controls">
                        <select class="template-category-dropdown">
                            <option value="all">Category</option>
                            <option value="hero">Hero Sections</option>
                            <option value="about">About Sections</option>
                            <option value="contact">Contact Sections</option>
                        </select>
                        <label class="template-favorites">
                            <input type="checkbox" id="favorites-checkbox" /> My Favorites
                        </label>
                        <input type="text" class="template-search" placeholder="Search" />
                    </div>
            
                    <!-- Template List -->
                    <div class="template-list">
                        <!-- Templates will be dynamically injected here -->
                    </div>
                </div>
            `;
            

                turboAddonsModal = elementor.dialogsManager.createWidget('lightbox', {
                    id: 'template-library-modal',
                    className: 'elementor-templates-modal',
                    closeButton: true,
                    closeButtonLabel: 'Close',
                });
                
                // Set the modal content explicitly
                turboAddonsModal.setMessage(modalContent);
                turboAddonsModal.show();


                // Bind tab click
                jQuery('.template-tab-button').on('click', function () {
                    const category = jQuery(this).data('category');
                    console.log('category',category);
                    jQuery('.template-tab-button').removeClass('active');
                    jQuery(this).addClass('active');
                    loadTemplates(category);
                });

                // Default: Load Blocks
                loadTemplates('blocks');
            }
        );
    });

    // Add close button functionality
    jQuery(document).on('click', '.template-close-button', function () {
        if (turboAddonsModal) {
            console.log("HI");
            turboAddonsModal.hide(); // Hide the modal
        }
    });

    // Load templates from folder structure
    function loadTemplates(category) {
        const templateList = jQuery('.template-list');
        templateList.html('<p>Loading templates...</p>');
    
        const requestUrl = `${tradAddonsData.pluginURL}library/templates/${category}/index.json`;
    
        jQuery.ajax({
            url: requestUrl,
            type: 'GET',
            dataType: 'json',
            success: function (templates) {
                if (templates.length === 0) {
                    templateList.html('<p>No templates available for this category.</p>');
                    return;
                }
    
                let templateHTML = '<div class="template-items">';
                templates.forEach((template) => {
                    templateHTML += `
                        <div class="template-item" data-id="${template.id}">
                            <img src="${template.preview}" alt="${template.title}" />
                            <h4>${template.title}</h4>
                            <div class="template-actions">
                                <button class="preview-template" data-id="${template.id}" data-category="${category}">Preview</button>
                                <button class="insert-template" data-id="${template.id}" data-category="${category}">Insert</button>
                            </div>
                        </div>
                    `;
                });
                templateHTML += '</div>';
                templateList.html(templateHTML);
                // Bind actions to dynamically added content
                bindTemplateActions(category);
            },
            error: function () {
                templateList.html('<p>Error loading templates. Please try again.</p>');
            },
        });
    }
    

    function bindTemplateActions(category) {
        jQuery('.preview-template').on('click', function () {
            const templateId = jQuery(this).data('id');
            previewTemplate(templateId, category); // Preview the selected template
        });
    
        jQuery('.insert-template').on('click', function () {
            const templateId = jQuery(this).data('id');
            insertTemplate(templateId, category); // Insert the selected template
        });
    }
    

    function previewTemplate(templateId, category) {
        const templateList = jQuery('.template-list');
        templateList.html('<p>Loading preview...</p>');
    
        const requestUrl = `${tradAddonsData.pluginURL}library/templates/${category}/${templateId}.json`;
        console.log(`Fetching Preview: ${requestUrl}`);
    
        jQuery.ajax({
            url: requestUrl,
            type: 'GET',
            dataType: 'json',
            success: function (templateData) {
                // Replace template list with the preview layout
                templateList.html(`
                    <div class="template-preview">
                        <h3>Preview: ${templateData.title}</h3>
                        <img src="${templateData.preview}" alt="${templateData.title}" />
                        <div class="template-preview-actions">
                            <button class="back-to-templates">Back</button>
                            <button class="insert-template" data-id="${templateId}" data-category="${category}">Insert</button>
                        </div>
                    </div>
                `);
    
                // Bind Back button
                jQuery('.back-to-templates').on('click', function () {
                    loadTemplates(category); // Reload the templates
                });
    
                // Bind Insert button
                jQuery('.insert-template').on('click', function () {
                    insertTemplate(templateId, category);
                });
            },
            error: function () {
                templateList.html('<p>Error loading preview. Please try again.</p>');
            },
        });
    }
    

    function insertTemplate(templateId, category) {
        const requestUrl = `${tradAddonsData.pluginURL}library/templates/${category}/${templateId}.json`;
        console.log(`Fetching Template for Insert: ${requestUrl}`);
    
        jQuery.ajax({
            url: requestUrl,
            type: 'GET',
            dataType: 'json',
            success: function (templateData) {
                console.log('Inserting Template:', templateData);
    
                $e.run('document/elements/import', {
                    model: window.elementor.elementsModel,
                    data: templateData,
                    options: {},
                });
    
                // Close the modal after insertion
                if (turboAddonsModal) {
                    turboAddonsModal.hide();
                }
            },
            error: function () {
                alert('Error inserting the template. Please try again.');
            },
        });
    }
    
});







