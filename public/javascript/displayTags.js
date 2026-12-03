// Takes the elements of tags based on their IDs
document.addEventListener('DOMContentLoaded', function() {
    const tagInput = document.getElementById('tag-input');
    const tagsDisplay = document.getElementById('tags-display');
    const hiddenInputsContainer = document.getElementById('hidden-tags-inputs');

    // Reads the tags from the global window variable (converted from PHP to JS in Blade)
    let tags = window.oldTags || [];

    // If there are tags in the array calls the function for rendering
    if(tags.length > 0) {
        renderTags();
    }

    // Adds an event Listener for tagInput and triggers when user clicks a key in the keyboard
    tagInput.addEventListener('keydown', function(e) {
        // If the key is Enter or ,
        if (e.key === 'Enter' || e.key === ',') {
            // Prevents for submitting the whole form if user press the key Enter
            e.preventDefault();
            // Add the value of the tag (name) in the tagInput field
            addTag(tagInput.value);
        }
    });

    // Function to add a tag with param value
    function addTag(value) {
        // Trims the unnecessary spaces in the start and in the end of the name
        const tag = value.trim();

        // If the tag is valid and tag is not included in the array
        if (tag && !tags.includes(tag)) {
            // Adds the tag in the array of the tags
            tags.push(tag);
            // Display the tags
            renderTags();
        }
        // Clears the field of the tagInput
        tagInput.value = '';
    }

    // Function to remove tags
    function removeTag(tagToRemove) {
        // Filters the tags array and for each tag compares if it is equal with tag we want to remove
        tags = tags.filter(t => t !== tagToRemove);

        // Displays the tags
        renderTags();
    }

    // Function to render the tags
    function renderTags() {

        // Clears the field of the tagsDisplay
        tagsDisplay.innerHTML = '';

        // Clears the display tags
        hiddenInputsContainer.innerHTML = '';

        // Retrieves the tags array
        tags.forEach(tag => {
            // Creates a span tag for HTML
            const span = document.createElement('span');
            // Sets the name of the class 'tag-badge'
            span.className = 'tag-badge';
            // Fills the context of span with a tag that user writes
            span.textContent = tag + ' ';

            // Creates an element for icon for 'X'
            const closeIcon = document.createElement('i');
            // Sets the name of the class 'fa-solid fa-xmark tag-remove-icon'
            closeIcon.className = 'fa-solid fa-xmark tag-remove-icon';
            // Adds an event listener in the icon, if it clicked remove the tag
            closeIcon.addEventListener('click', () => removeTag(tag));

            // Puts the close icon inside the span (parent:span, child:closeIcon)
            span.appendChild(closeIcon);
            // Displays whole span
            tagsDisplay.appendChild(span);

            // Creates an input element
            const hiddenInput = document.createElement('input');
            // Sets attribute type = 'hidden'
            hiddenInput.type = 'hidden';
            // Sets attribute name = 'tags[]'
            hiddenInput.name = 'tags[]';
            // Sets attribute value = 'tag'
            hiddenInput.value = tag;
            // In the div with id hiddenInputsContainer put the input field we created
            // (parent: div, child: input)
            hiddenInputsContainer.appendChild(hiddenInput);
        });
    }
});
