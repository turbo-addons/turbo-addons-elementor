// Observe DOM changes for the appearance of the element
const observer = new MutationObserver(() => {
    const copyBtn = document.getElementById("trad_copy_button");
    if (copyBtn) {
        console.log("HI"); // Confirming the button was found
        copyBtn.addEventListener("click", () => {
            console.log("HI-2"); // This should be logged on each click

            // Perform the copying logic here
            let target = copyBtn.getAttribute('data-target');
            if (target === '3') {
                let code = copyBtn.getAttribute('data-code');
                
                // Add active class
                copyBtn.classList.add('active');
                // Copy the code to clipboard
                navigator.clipboard.writeText(code);
                // Change the text to 'copied' message
                copyBtn.textContent = copyBtn.getAttribute('data-copied');
                // Revert to original code after 5 seconds
                setTimeout(function() {
                    copyBtn.textContent = code;
                }, 3000);
            } 
            else {
                let codeElement = copyBtn.closest('.trad-coupon-code-inner').querySelector('.trad-coupon-code');
                let code = codeElement ? codeElement.textContent : '';
                // Set the text to 'copied' message
                copyBtn.textContent = copyBtn.getAttribute('data-copied');
                // Copy the text to clipboard
                navigator.clipboard.writeText(code);
            }
        });

        // Stop observing after the button is found and event is attached
        observer.disconnect();
    }
});

// Start observing the document for changes
observer.observe(document.body, { childList: true, subtree: true });

