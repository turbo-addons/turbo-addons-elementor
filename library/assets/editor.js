jQuery(document).ready(function () {
    if (typeof elementor !== 'undefined' && typeof elementor.dialogsManager !== 'undefined') {
        console.log("Elementor dependencies loaded.");
        initializeTurboAddons();
    } else {
        console.error("Elementor is not loaded. Ensure it is active and the page uses Elementor.");
    }

    let turboAddonsModal;
    // Modify the Add Section Template

    function initializeTurboAddons() {
        const templateAddSection = jQuery('#tmpl-elementor-add-section');
        // Start Add Icon on Editor
        if (templateAddSection.length > 0) {
            let oldTemplateButton = templateAddSection.html();
            // Add custom button for Turbo Addons
            const customButton = `
            <div 
                class="elementor-add-section-area-button elementor-turbo-addons-template-button" 
                title="Turbo Addons"
                style="
                    width: 40px; 
                    height: 40px; 
                    background-image: url('${tradAddonsData.iconURL}'); 
                    background-size: cover; 
                    background-position: center; 
                    background-repeat: no-repeat;
                    transition: opacity 0.3s ease; /* Smooth transition for hover effect */
                "
                onmouseover="this.style.opacity='0.5'"
                onmouseout="this.style.opacity='1'"
            >
            </div>
        `;
    
            // Inject the custom button
            oldTemplateButton = oldTemplateButton.replace(
                '<div class="elementor-add-section-drag-title',
                customButton + '<div class="elementor-add-section-drag-title'
            );
    
            templateAddSection.html(oldTemplateButton);
        }
    }

    // End Add Icon on Editor
    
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
                        <select class="template-category-dropdown"></select>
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
                    jQuery('.template-tab-button').removeClass('active');
                    jQuery(this).addClass('active');
                    // loadTemplates(category);
                    updateDropdownOptions(category);
                });

                // Default: Load Blocks
                // loadTemplates('blocks');
                updateDropdownOptions('blocks');
            }
        );
    });

    // Add close button functionality
    jQuery(document).on('click', '.template-close-button', function () {
        if (turboAddonsModal) {
            turboAddonsModal.hide(); // Hide the modal
        }
    });

    // Update dropdown options based on the selected tab
    function updateDropdownOptions(category) {
        const dropdown = jQuery('.template-category-dropdown');
        dropdown.empty();

        if (category === 'blocks') {
            dropdown.append(`
                <option value="all">All Categories</option>
                <option value="Block-A">Block A</option>
                <option value="Block-B">Block B</option>
            `);
        } else if (category === 'pages') {
            dropdown.append(`
                <option value="all">All Categories</option>
                <option value="Page-A">Page A</option>
                <option value="Page-B">Page B</option>
            `);
        }

        // Load templates based on the default option
        loadTemplatesByCategory(category, 'all');
    }

    // Handle dropdown change event
    jQuery(document).on('change', '.template-category-dropdown', function () {
        const selectedCategory = jQuery(this).val();
        const activeTab = jQuery('.template-tab-button.active').data('category');
        loadTemplatesByCategory(activeTab, selectedCategory);
    });

    // Load templates dynamically based on category and dropdown selection
    function loadTemplatesByCategory(tabCategory, selectedCategory) {
        const templateList = jQuery('.template-list');
        templateList.html('<p>Loading templates...</p>');

        const requestUrl = `${tradAddonsData.pluginURL}library/templates/${tabCategory}/index.json`;
        console.log(requestUrl);
        const isProActive = tradAddonsData.isProActive;
        jQuery.ajax({
            url: requestUrl,
            type: 'GET',
            dataType: 'json',
            success: function (templates) {
                const filteredTemplates = templates.filter(template =>
                    selectedCategory === 'all' || template.cat === selectedCategory
                );

                if (filteredTemplates.length === 0) {
                    templateList.html('<p>No templates available for this category.</p>');
                    return;
                }

                let templateHTML = '<div class="template-items">';
                filteredTemplates.forEach((template) => {
                    let buttonHTML = '';

                    // Check if template is a "pro" type and the pro plugin is active
                    if (template.type === 'pro') {
                        console.log('isProActive', isProActive);
                        if (isProActive == template.type) {
                            // Show "Insert" button if Pro plugin is active
                            buttonHTML = `
                                <button class="insert-template" data-id="${template.id}" data-category="${tabCategory}">Insert</button>
                            `;
                        } else {
                            // Show "Pro" button if Pro plugin is not active
                            buttonHTML = `
                                <button class="pro-button" onclick="window.location.href='https://turbo-addons.com/pricing/'">Pro</button>
                            `;
                        }
                    } else {
                        // Show "Insert" button for free templates
                        buttonHTML = `
                            <button class="insert-template" data-id="${template.id}" data-category="${tabCategory}">Insert</button>
                        `;
                    }
                    templateHTML += `
                        <div class="template-item" data-id="${template.id}">
                            <img src="${template.preview}" alt="${template.title}" />
                            <h4>${template.title}</h4>
                            <div class="template-actions">
                                <button class="preview-template" data-id="${template.id}" data-category="${tabCategory}">Preview</button>
                                ${buttonHTML}
                            </div>
                        </div>
                    `;
                });
                templateHTML += '</div>';
                templateList.html(templateHTML);

                bindTemplateActions(tabCategory);
            },
            error: function () {
                templateList.html('<p>Error loading templates. Please try again.</p>');
            },
        });
    }

    // Add event listener to handle search
    jQuery(document).on('input', '.template-search', function () {
        const searchTerm = jQuery(this).val().toLowerCase(); // Get the search input value
        const activeTab = jQuery('.template-tab-button.active').data('category'); // Get the active tab category

        // Fetch the templates and filter based on the search term
        loadTemplatesBySearch(activeTab, searchTerm);
    });

    // Load templates dynamically based on search input
    function loadTemplatesBySearch(tabCategory, searchTerm) {
        const templateList = jQuery('.template-list');
        templateList.html('<p>Searching templates...</p>');

        const requestUrl = `${tradAddonsData.pluginURL}library/templates/${tabCategory}/index.json`;
        const isProActive = tradAddonsData.isProActive;
        jQuery.ajax({
            url: requestUrl,
            type: 'GET',
            dataType: 'json',
            success: function (templates) {
                // Filter templates based on searchTerm (check both `cat` and `title`)
                const filteredTemplates = templates.filter(template =>
                    template.cat.toLowerCase().includes(searchTerm) ||
                    template.title.toLowerCase().includes(searchTerm)
                );

                if (filteredTemplates.length === 0) {
                    templateList.html('<p>No templates match your search.</p>');
                    return;
                }

                // Render the filtered templates
                let templateHTML = '<div class="template-items">';
                filteredTemplates.forEach((template) => {
                    let buttonHTML = '';

                    // Check if template is a "pro" type and the pro plugin is active
                    if (template.type === 'pro') {
                        console.log('isProActive', isProActive);
                        if (isProActive == template.type) {
                            // Show "Insert" button if Pro plugin is active
                            buttonHTML = `
                                <button class="insert-template" data-id="${template.id}" data-category="${tabCategory}">Insert</button>
                            `;
                        } else {
                            // Show "Pro" button if Pro plugin is not active
                            buttonHTML = `
                                <button class="pro-button" onclick="window.location.href='https://turbo-addons.com/pricing/'">Pro</button>
                            `;
                        }
                    } else {
                        // Show "Insert" button for free templates
                        buttonHTML = `
                            <button class="insert-template" data-id="${template.id}" data-category="${tabCategory}">Insert</button>
                        `;
                    }
                    templateHTML += `
                        <div class="template-item" data-id="${template.id}">
                            <img src="${template.preview}" alt="${template.title}" />
                            <h4>${template.title}</h4>
                            <div class="template-actions">
                                <button class="preview-template" data-id="${template.id}" data-category="${tabCategory}">Preview</button>
                                ${buttonHTML}
                            </div>
                        </div>
                    `;
                });
                templateHTML += '</div>';
                templateList.html(templateHTML);

                // Bind actions to dynamically added content
                bindTemplateActions(tabCategory);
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
    
        const requestUrl = `${tradAddonsData.pluginURL}library/templates/${category}/index.json`;
        const isProActive = tradAddonsData.isProActive;
        jQuery.ajax({
            url: requestUrl,
            type: 'GET',
            dataType: 'json',
            success: function (templateData) {
                // Find the matching template by ID
                const template = templateData.find(item => item.id === templateId);
    
                if (template) {
                    // Inside the success function of your AJAX call
                    let buttonHTML = '';

                    // Check if template is a "pro" type and the pro plugin is active
                    if (template.type === 'pro') {
                        if ( isProActive === template.type ) {
                            // Show "Insert" button if Pro plugin is active
                            buttonHTML = `
                                <button class="insert-template" data-id="${templateId}" data-category="${category}">Insert</button>
                            `;
                        } else {
                            // Show "Pro" button if Pro plugin is not active
                            buttonHTML = `
                                <button class="pro-button" onclick="window.location.href='https://turbo-addons.com/pricing/'">Pro</button>
                            `;
                        }
                    } else {
                        // Show "Insert" button for free templates
                        buttonHTML = `
                            <button class="insert-template" data-id="${templateId}" data-category="${category}">Insert</button>
                        `;
                    }
                    // If template is found, display the iframe instead of the image
                    templateList.html(`
                        <div class="template-preview">
                            <h3>Preview: ${template.title}</h3>
                            <iframe 
                                src="${template.iframe}" 
                                width="100%" 
                                height="400" 
                                style="border: none;"
                            ></iframe>
                            <div class="template-preview-actions">
                                <button class="back-to-templates">Back</button>
                                ${buttonHTML}
                            </div>
                        </div>
                    `);
    
                    // Bind Back button
                    jQuery('.back-to-templates').on('click', function () {
                        loadTemplatesByCategory(category, 'all'); // Reload the templates
                    });
    
                    // Bind Insert button
                    jQuery('.insert-template').on('click', function () {
                        insertTemplate(templateId, category);
                    });
                } else {
                    // If no matching template is found
                    templateList.html('<p>Template not found. Please try again.</p>');
                }
            },
            error: function () {
                templateList.html('<p>Error loading preview. Please try again.</p>');
            },
        });
    }
    
    

    function insertTemplate(templateId, category) {
        const requestUrl = `${tradAddonsData.pluginURL}library/templates/${category}/${templateId}.json`;
        jQuery.ajax({
            url: requestUrl,
            type: 'GET',
            dataType: 'json',
            success: function (templateData) { 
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