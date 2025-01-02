jQuery(document).ready(function () {
    if (typeof elementor !== 'undefined' && typeof elementor.dialogsManager !== 'undefined') {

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
                    <div class="trad-template-library-header-wraper">
                        <div class="trad-template-library-header-logo-section">
                            <button class="trad-template-close-button" title="Close">&times; <span class="trad-close-btn-divider"></span></button> <!-- Close Button -->
                            <img class="trad-kit-modal-icon" src="https://turbo-addons.com/wp-content/uploads/2024/12/turbo-addons-logo.webp" alt="turbo-icons" />
                            
                        </div>
                        
                        <!-- Tab Navigation -->
                        <div class="trad-template-kit-tabs">
                            <button class="trad-template-tab-button active" data-category="blocks">Blocks</button>
                            <button class="trad-template-tab-button" data-category="pages">Pages</button>
                            <!-- <button class="trad-template-tab-button" data-category="Footer">Footer</button> -->
                            <!-- <button class="trad-template-tab-button" data-category="Header">Header</button> -->
                        </div>
                    </div>
            
                    <!-- Controls -->
                    <div class="trad-template-controls-filter">
                        <select class="trad-template-category-dropdown"></select>
                        <input type="text" class="trad-template-search-filter" placeholder="Search" />
                    </div>
            
                    <!-- Template List -->
                    <div class="trad-template-list">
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
                jQuery('.trad-template-tab-button').on('click', function () {
                    const category = jQuery(this).data('category');
                    jQuery('.trad-template-tab-button').removeClass('active');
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
    jQuery(document).on('click', '.trad-template-close-button', function () {
        if (turboAddonsModal) {
            turboAddonsModal.hide(); // Hide the modal
        }
    });

    // Update dropdown options based on the selected tab
    function updateDropdownOptions(category) {
        const dropdown = jQuery('.trad-template-category-dropdown');
        dropdown.empty();

        if (category === 'blocks') {
            dropdown.append(`
                <option value="all">All Categories</option>
                <option value="team">Team</option>
                <option value="about">About</option>
            `);
        } else if (category === 'pages') {
            dropdown.append(`
                <option value="all">All Categories</option>
                <option value="about">About</option>
                <option value="portfolioA">portfolioA</option>
                <option value="portfolioB">portfolioB</option>
            `);
        }

        // Load templates based on the default option
        loadTemplatesByCategory(category, 'all');
    }

    // Handle dropdown change event
    jQuery(document).on('change', '.trad-template-category-dropdown', function () {
        const selectedCategory = jQuery(this).val();
        const activeTab = jQuery('.trad-template-tab-button.active').data('category');
        loadTemplatesByCategory(activeTab, selectedCategory);
    });

    // Load templates dynamically based on category and dropdown selection
    function loadTemplatesByCategory(tabCategory, selectedCategory) {
        const templateList = jQuery('.trad-template-list');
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

                let templateHTML = '<div class="trad-library-template-items">';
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
                                <button class="pro-button trad-go-pro-kit" onclick="window.location.href='https://turbo-addons.com/pricing/'">Go Pro</button>
                            `;
                        }
                    } else {
                        // Show "Insert" button for free templates
                        buttonHTML = `
                            <button class="insert-template" data-id="${template.id}" data-category="${tabCategory}">Insert</button>
                        `;
                    }
                    templateHTML += `
                        <div class="trad-library-template-item" data-id="${template.id}">
                            <img src="${template.preview}" alt="${template.title}" />
                            <h4>${template.title}</h4>
                            <div class="trad-template-kit-actions">
                                <button class="preview-template" data-id="${template.id}" data-category="${tabCategory}">Preview</button>
                                ${buttonHTML}
                            </div>
                            <div class="trad-library-template-badge">${template.type}</div>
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
    jQuery(document).on('input', '.trad-template-search-filter', function () {
        const searchTerm = jQuery(this).val().toLowerCase(); // Get the search input value
        const activeTab = jQuery('.trad-template-tab-button.active').data('category'); // Get the active tab category

        // Fetch the templates and filter based on the search term
        loadTemplatesBySearch(activeTab, searchTerm);
    });

    // Load templates dynamically based on search input
    function loadTemplatesBySearch(tabCategory, searchTerm) {
        const templateList = jQuery('.trad-template-list');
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
                let templateHTML = '<div class="trad-library-template-items">';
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
                                <button class="pro-button trad-go-pro-kit" onclick="window.location.href='https://turbo-addons.com/pricing/'">Go Pro</button>
                            `;
                        }
                    } else {
                        // Show "Insert" button for free templates
                        buttonHTML = `
                            <button class="insert-template" data-id="${template.id}" data-category="${tabCategory}">Insert</button>
                        `;
                    }
                    templateHTML += `
                        <div class="trad-library-template-item" data-id="${template.id}">
                            <img src="${template.preview}" alt="${template.title}" />
                            <h4>${template.title}</h4>
                            <div class="trad-template-kit-actions">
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
        const templateList = jQuery('.trad-template-list');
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
                                <button class="insert-template" data-id="${templateId}" data-category="${category}">Apply Template</button>
                            `;
                        } else {
                            // Show "Pro" button if Pro plugin is not active
                            buttonHTML = `
                                <button class="pro-button trad-go-pro-kit" onclick="window.location.href='https://turbo-addons.com/pricing/'">Go Pro</button>
                            `;
                        }
                    } else {
                        // Show "Insert" button for free templates
                        buttonHTML = `
                            <button class="insert-template" data-id="${templateId}" data-category="${category}">Apply Template</button>
                        `;
                    }
                    // If template is found, display the iframe instead of the image
                    templateList.html(`
                        <div class="trad-template-preview">
                            <div class="trad-template-preview-action-wraper">
                                <h3>Preview: ${template.title}</h3>
                                <div class="template-preview-actions">
                                ${buttonHTML}
                                <button class="back-to-templates">Back</button>
                                
                            </div>
                            </div>
                            <iframe 
                                class="trad-preview-iframe"
                                src="${template.iframe}" 
                                width="100%";
                                style="border: none;"
                            ></iframe>
                            
                        </div>
                    `);

                    document.querySelector(".trad-preview-iframe").style.height = window.innerHeight + 316 + "px";
    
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
                // Deep clone the JSON to avoid direct manipulation
                const clonedTemplateData = JSON.parse(JSON.stringify(templateData));
    
                // Regenerate IDs for the cloned data
                regenerateAllIds(clonedTemplateData);
    
                console.log("Transformed Template Data: ", clonedTemplateData);
    
                // Run the insertion process
                $e.run('document/elements/import', {
                    model: window.elementor.elementsModel,
                    data: clonedTemplateData,
                    options: {},
                });
    
                // Close the modal after insertion
                if (turboAddonsModal) {
                    turboAddonsModal.hide();
                }
    
                console.log(`Template ID: ${templateId} inserted successfully.`);
            },
            error: function () {
                alert('Error inserting the template. Please try again.');
            },
        });
    }
    
    // Function to regenerate all IDs in the template
    function regenerateAllIds(element) {
        // If element has a content array, loop through all elements
        if (element.content && Array.isArray(element.content)) {
            element.content.forEach((item, index) => {
                let uID = item.id;  // Use 'let' to allow reassignment of uID
        
                if (uID) {
                    // console.log(`Element ${index} - Old ID: ${uID}`);
                    const oldId = uID;  // Save the old ID for logging
                    uID = generateUniqueId();  // Regenerate the ID
                    // console.log(`Regenerated ID for element ${index}: ${oldId} -> ${uID}`); // Log old and new ID
                    item.id = uID; // Update the element's ID with the regenerated ID
                }

                // If item has nested elements, loop through them and regenerate their IDs as well
                if (item.elements && Array.isArray(item.elements)) {
                    item.elements.forEach((nestedItem, nestedIndex) => {
                        let nestedId = nestedItem.id; // Get the nested element's id

                        if (nestedId) {
                            const oldNestedId = nestedId; // Save the old nested ID for logging
                            nestedId = generateUniqueId(); // Regenerate the ID for the nested item
                            // console.log(`Regenerated ID for nested element ${nestedIndex}: ${oldNestedId} -> ${nestedId}`); // Log old and new ID
                            nestedItem.id = nestedId; // Update the nested element's ID with the regenerated ID
                        }
                        
                        // Recursively regenerate IDs for any further nested elements inside nestedItem
                        if (nestedItem.elements && Array.isArray(nestedItem.elements)) {
                            regenerateAllIds(nestedItem);  // Recursively process further nested elements
                        }
                    });
                }
            });
        }

        // Check for widget elements, and regenerate the IDs of image list items and their _id
        if (element.settings && element.settings.image_list) {
            element.settings.image_list.forEach((imageItem) => {
                if (imageItem._id) {
                    const oldId = imageItem._id;  // Save the old _id for logging
                    imageItem._id = generateUniqueId();  // Regenerate the _id for each image
                    // console.log(`Regenerated ID for image item: ${oldId} -> ${imageItem._id}`); // Log old and new _id
                }
            });
        }

        // If element contains nested elements directly, process them recursively as well
        if (element.elements && Array.isArray(element.elements)) {
            element.elements.forEach((childElement, index) => {
                let childId = childElement.id; // Get the child element's id

                if (childId) {
                    const oldChildId = childId; // Save the old child ID for logging
                    childId = generateUniqueId(); // Regenerate the ID for the child element
                    // console.log(`Regenerated ID for child element ${index}: ${oldChildId} -> ${childId}`); // Log old and new ID
                    childElement.id = childId; // Update the child element's ID with the regenerated ID
                }

                // Recursively process any further nested elements inside the child
                regenerateAllIds(childElement);  // Recursively process nested elements
            });
        }
    }

    // Generate a unique ID
    function generateUniqueId() {
        // Using timestamp combined with a random string for uniqueness
        return 'el-' + Date.now().toString(36) + Math.random().toString(36).substr(2, 9);
    }
  
    
});