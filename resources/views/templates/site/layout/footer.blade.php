</main>
        <!-- Footer -->
        <footer class="bg-dark text-white pt-5 pb-4">
            <div class="container text-center text-md-start">
                <div class="row">
                    <!--const editableSections = document.querySelectorAll('#mainCarousel, #missions, #about-us');-->

                    <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                            <h5 class="footer-title text-uppercase fw-bold text-primary">Your Logo</h5>
                            <p class="footer-desc">Here you can use rows and columns to organize your footer content. Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                    </div>

                    <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                            <h5 class="footer-title text-uppercase fw-bold text-primary">Quick Links</h5>
                            <ul class="footer-links list-unstyled">
                                <li><a href="/" class="text-white text-decoration-none">Home</a></li>
                                <li><a href="#missions" class="text-white text-decoration-none">About</a></li>
                                <li><a href="#" class="text-white text-decoration-none">Contact</a></li>
                            </ul>
                    </div>

                    <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                            <h5 class="footer-title text-uppercase fw-bold text-primary">Useful links</h5>
                            <ul class="footer-links list-unstyled">
                                <li><a href="{{ route('login') }}" class="text-white text-decoration-none">Login</a></li>
                                <li><a href="{{ route('registration') }}" class="text-white text-decoration-none">Register</a></li>
                                <li><a href="#" class="text-white text-decoration-none">Help</a></li>
                            </ul>
                    </div>

                    <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                            <h5 class="footer-title text-uppercase fw-bold text-primary">Contact</h5>
                            <ul class="footer-contact list-unstyled">
                                <li><i class="fas fa-home me-3"></i> New York, NY 2023, US</li>
                                <li><i class="fas fa-envelope me-3"></i> info@example.com</li>
                                <li><i class="fas fa-phone me-3"></i> + 01 234 567 88</li>
                                <li><i class="fas fa-print me-3"></i> + 01 234 567 89</li>
                            </ul>
                    </div>
                </div>

                <hr class="mb-4">

                <div class="row align-items-center">
                    <div class="col-md-7 col-lg-8">
                            <p class="mb-0">Copyright ©{{ date('Y') }} All rights reserved by:
                                <a href="#" class="text-primary text-decoration-none"><strong>Your Company</strong></a>
                            </p>
                    </div>
                </div>
            </div>
        </footer>

<style>
    .floating-upload-btn {
        position: fixed;
        bottom: 25px;
        right: 25px;
        z-index: 1030; /* Ensure it's above most content */
        width: 45px;
        height: 45px;
        font-size: 1.1rem;
        /* Hide by default and add transition */
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
        /* Center the icon */
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .floating-upload-btn.show {
        opacity: 1;
        visibility: visible;
    }
</style>

@auth
<!-- Floating Action Button to trigger modal -->
<button type="button" class="btn btn-primary rounded-pill shadow-lg floating-upload-btn" data-bs-toggle="modal" data-bs-target="#fileUploadModal" title="Upload Files">
    <i class="fas fa-pencil-alt"></i>
</button>





<!-- The Modal -->
<div class="modal fade" id="fileUploadModal" tabindex="-1" aria-labelledby="fileUploadModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="fileUploadModalLabel">Customize Your Content</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
    <form id="customizeFooterForm" action="{{ route('customize-page.create') }}" method="POST" enctype="multipart/form-data">
            @csrf
          <div class="row">
            <div class="col-md-6 border-end">
              <div class="mb-3">
                <label for="fileInput1" class="form-label">Caption</label>
                <input class="form-control" type="text" id="caption" name="caption">
                @if($errors->has('caption'))
                    <div class="text-danger small">{{ $errors->first('caption') }}</div>
                @endif
              </div>
              <div class="mb-3">
                <label for="fileInput2" class="form-label">Upload Image</label>
                <input class="form-control" type="file" id="imageUploadInput" name="image" required>
                @if($errors->has('image'))
                    <div class="text-danger small">{{ $errors->first('image') }}</div>
                @endif
              </div>
              <div class="mb-3">
                  
              <input type="text" id="parentId" name="section" class="d-none">
                @if($errors->has('section'))
                    <div class="text-danger small">{{ $errors->first('section') }}</div>
                @endif
</div>
             <div class="mb-3">
                <label for="colorPaletteSelect" class="form-label">Color Palettes</label>
                <select class="form-select" id="colorPaletteSelect" name="color_palette">
                @if($errors->has('color_palette'))
                    <div class="text-danger small">{{ $errors->first('color_palette') }}</div>
                @endif
                @if($errors->has('color'))
                    <div class="text-danger small">{{ $errors->first('color') }}</div>
                @endif

                </select>
                hffh<br>
                <input type="text" name="color" id="colorNameField" value="black" hidden>
                
              </div>
              <div class="mb-3">
                  <label for="messageText" class="form-label">Additional Information</label>
                  <textarea class="form-control" id="messageText" rows="4" name="paragraph_text"></textarea>
                @if($errors->has('paragraph_text'))
                    <div class="text-danger small">{{ $errors->first('paragraph_text') }}</div>
                @endif
              </div>
            </div>
             
            <div class="col-md-6" style="height: 400px; overflow: hidden;">
                <h5 class="text-center mb-3">Preview</h5>
                <div id="domPreviewContainer" class="border rounded" style="transform: scale(0.55); transform-origin: top left; width: 181.81%; height: 181.81%;">
                    <!-- Cloned DOM will be dynamically inserted here -->
                </div>

            </div>
            <input type="text" id="pageName" class="d-none" name="page_name" value="{{ request()->path() }}">
            @if($errors->has('page_name'))
                <div class="text-danger small">{{ $errors->first('page_name') }}</div>
            @endif
          </div>
        </form>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Submit</button>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('customizeFooterForm');
    const submitBtn = form.closest('.modal-content').querySelector('.btn-primary');
    submitBtn.addEventListener('click', function (e) {
        // Get selected color name from palette dropdown
        const paletteSelect = document.getElementById('colorPaletteSelect');
        const colorName = paletteSelect.options[paletteSelect.selectedIndex]?.text || '';
        document.getElementById('colorNameField').value = colorName;

        // Get parent DOM selector (active section id)
        const parentId = document.getElementById('parentId').value;
        //document.getElementById('sectionField').value = parentId;

        // Optionally, submit the form here via AJAX or let it submit normally
        form.submit();
    });
});
</script>
      </div>

    </div>
  </div>
</div>
@endauth


<!-- Logo Modal -->
<div class="modal fade" id="logoModal" tabindex="-1" aria-labelledby="logoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoModalLabel">Upload Logo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6 border-end">
            <form id="logoUploadForm" action="{{ route('logo') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <label for="logoImage" class="form-label">Select Logo Image</label>
                <input class="form-control" type="file" id="logoImage" name="image" accept="image/*" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Upload</button>
            </form>
          </div>
          <div class="col-md-6 d-flex flex-column align-items-center justify-content-center">
            <h6>Logo Preview</h6>
            @php
              $logo = Auth::check() ? \App\Models\Logo::where('user_id', Auth::id())->latest()->first() : null;
            @endphp
            <div id="logoPreviewBox">
              @if($logo && $logo->file_name)
                <img src="{{ asset('uploads/' . $logo->file_name) }}" alt="Logo" class="img-fluid" style="max-height:120px;">
              @else
                <span class="text-muted">No logo uploaded yet.</span>
              @endif
            </div>
            <img id="logoPreviewImg" src="#" alt="Preview" class="img-fluid mt-2 d-none" style="max-height:120px;"/>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Only allow modal for logged in users
    @if(Auth::check())
      document.querySelector('.navbar-brand').addEventListener('click', function(e) {
        e.preventDefault();
        var logoModal = new bootstrap.Modal(document.getElementById('logoModal'));
        logoModal.show();
      });
    @endif
    // Preview selected image before upload
    var logoInput = document.getElementById('logoImage');
    var previewImg = document.getElementById('logoPreviewImg');
    if(logoInput) {
      logoInput.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
          var reader = new FileReader();
          reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewImg.classList.remove('d-none');
          }
          reader.readAsDataURL(this.files[0]);
        }
      });
    }
  });
</script>

            <script src="{{ asset('styles/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

            @auth
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const uploadBtn = document.querySelector('.floating-upload-btn');
                    const editableSections = document.querySelectorAll('#mainCarousel, #missions, #about-us');
                    let activeSection = null;

                    const showButton = (event) => {
                        activeSection = event.currentTarget;
                        let positioningElement = activeSection;

                        const rect = positioningElement.getBoundingClientRect();
                        const buttonSize = 45; // As defined in CSS
                        
                        // Always calculate position relative to the viewport, then add scroll offset
                        const topPosition = rect.top + window.scrollY + (rect.height / 2) - (buttonSize / 2);
                        const leftPosition = rect.left + window.scrollX + (rect.width / 2) - (buttonSize / 2);

                        uploadBtn.style.top = `${topPosition}px`;
                        uploadBtn.style.left = `${leftPosition}px`;
                        uploadBtn.style.position = 'absolute'; // Use absolute positioning relative to the document
                        uploadBtn.classList.add('show');
                    };

                    const hideButton = () => {
                        setTimeout(() => {
                            // Check if the mouse is over the button or the active section
                            const isHoveringButton = uploadBtn.matches(':hover');
                            const isHoveringSection = activeSection ? activeSection.matches(':hover') : false;

                            if (!isHoveringButton && !isHoveringSection) {
                                uploadBtn.classList.remove('show');
                                activeSection = null;
                            }
                        }, 300); // A small delay to allow moving mouse between section and button
                    };

                    editableSections.forEach(section => {
                        section.addEventListener('mouseover', showButton);
                        section.addEventListener('mouseleave', hideButton);
                    });

                    // Keep button visible when hovering over it
                    uploadBtn.addEventListener('mouseenter', () => { uploadBtn.classList.add('show'); });
                    uploadBtn.addEventListener('mouseleave', hideButton);

                    const fileUploadModal = document.getElementById('fileUploadModal');
                    fileUploadModal.addEventListener('show.bs.modal', function (event) {
                        let context = activeSection;
                        if (!context) return;

                        let parentId, caption, paragraph, imageElement, imageUrl;

                        if (context.id === 'mainCarousel') {
                            context = document.querySelector('#mainCarousel .carousel-item.active');
                        }

                        if (context) {
                            parentId = context.id;
                            caption = context.querySelector('.caption')?.innerText;
                            paragraph = context.querySelector('.paragraph')?.innerText;
                            imageElement = context.querySelector('.image');

                            if (imageElement) {
                                if (imageElement.tagName === 'IMG') {
                                    imageUrl = imageElement.src;
                                } else {
                                    imageUrl = window.getComputedStyle(imageElement).backgroundImage;
                                }
                            }

                            document.getElementById('caption').value = caption || '';
                            document.getElementById('messageText').value = paragraph || '';
                            document.getElementById('parentId').value = parentId || '';

                            // Clone the context element for preview
                            const domPreviewContainer = document.getElementById('domPreviewContainer');
                            domPreviewContainer.innerHTML = ''; // Clear previous preview
                            const clonedNode = context.cloneNode(true);
                            
                            // Append the cloned node to the preview container
                            domPreviewContainer.appendChild(clonedNode);
                            
                            console.log('Parent ID:', parentId, 'Caption:', caption, 'Paragraph:', paragraph, 'Image URL:', imageUrl);
                        }

                        // Fetch and populate color palettes
                        const colorPaletteSelect = document.getElementById('colorPaletteSelect');
                        fetch('/api/design-palettes')
                            .then(response => response.json())
                            .then(data => {
                                colorPaletteSelect.innerHTML = '<option selected>Choose...</option>'; // Reset options
                                data.forEach(palette => {
                                    const option = document.createElement('option');
                                    option.value = palette.code;
                                    option.innerText = palette.color_name;
                                    option.dataset.code = palette.code;
                                    colorPaletteSelect.appendChild(option);
                                });
                            })
                            .catch(error => {
                                console.error('Error fetching color palettes:', error);
                                colorPaletteSelect.innerHTML = '<option selected>Error loading palettes</option>';
                            });
                    });

                    // Function to update the preview
                    function updatePreview() {
                        const domPreviewContainer = document.getElementById('domPreviewContainer');
                        const clonedNode = domPreviewContainer.firstChild;

                        if (!clonedNode) return;

                        // Update caption
                        const captionInput = document.getElementById('caption');
                        const captionElement = clonedNode.querySelector('.caption');
                        if (captionElement) {
                            captionElement.innerText = captionInput.value;
                        }

                        // Update paragraph
                        const messageTextInput = document.getElementById('messageText');
                        const paragraphElement = clonedNode.querySelector('.paragraph');
                        if (paragraphElement) {
                            paragraphElement.innerText = messageTextInput.value;
                        }
                    }

                    // Add event listeners to the input fields
                    const captionInput = document.getElementById('caption');
                    captionInput.addEventListener('input', updatePreview);

                    const messageTextInput = document.getElementById('messageText');
                    messageTextInput.addEventListener('input', updatePreview);

                    const imageUploadInput = document.getElementById('imageUploadInput');
                    imageUploadInput.addEventListener('change', function() {
                        const file = this.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                // Find the image element in the cloned node and update its src or background image
                                const domPreviewContainer = document.getElementById('domPreviewContainer');
                                const clonedNode = domPreviewContainer.firstChild;
                                if (!clonedNode) return;

                                let imageElement = clonedNode.querySelector('.image');
                                if (imageElement) {
                                    if (imageElement.tagName === 'IMG') {
                                        imageElement.src = e.target.result;
                                    } else {
                                        imageElement.style.backgroundImage = `url(${e.target.result})`;
                                    }
                                }
                                // Update the preview after coloimage loaded
                                updatePreview();
                            }
                            reader.readAsDataURL(file);
                        }
                    });

                    const colorPaletteSelect = document.getElementById('colorPaletteSelect');
                    colorPaletteSelect.addEventListener('change', function() {
                        const selectedColor = this.value;
                        if (!selectedColor || selectedColor === 'Choose...') return;

                        const domPreviewContainer = document.getElementById('domPreviewContainer');
                        const clonedNode = domPreviewContainer.firstChild;
                        if (!clonedNode) return;

                        // For carousel, we change the overlay. For about-us, set background/text color on the main container.
                        let bgTarget;
                        if (clonedNode.classList.contains('about-us') || clonedNode.id === 'missions') {
                            bgTarget = clonedNode;
                        } else {
                            const overlay = clonedNode.querySelector('.carousel-overlay');
                            bgTarget = overlay ? overlay : clonedNode;
                        }
                        bgTarget.style.backgroundColor = selectedColor;

                        // Normalize color for comparison
                        const isWhite = (color) => {
                            const whiteHex = ['#fff', '#ffffff'];
                            if (whiteHex.includes(color.toLowerCase())) return true;
                            // Check for rgb(255,255,255)
                            const div = document.createElement('div');
                            div.style.color = color;
                            document.body.appendChild(div);
                            const computed = getComputedStyle(div).color.replace(/ /g, '');
                            document.body.removeChild(div);
                            return computed === 'rgb(255,255,255)';
                        };

                        // Set foreground (text) color
                        const textColor = isWhite(selectedColor) ? 'black' : 'white';
                        if (clonedNode.classList.contains('about-us') || clonedNode.id === 'missions') {
                            // Set color on all text children of about-us or missions
                            clonedNode.querySelectorAll('.caption, .paragraph, h3, p, span, a, li').forEach(function(textEl) {
                                textEl.style.color = textColor;
                                textEl.style.backgroundColor = '';
                            });
                        } else {
                            bgTarget.style.color = textColor;
                            // Set colorNameField to white or black for backend
                            document.getElementById('colorNameField').value = textColor;
                            // Also update all text inside overlay, except .image elements and .image inside span in carousel-item
                            bgTarget.querySelectorAll('.caption, .paragraph, h3, p, span').forEach(function(textEl) {
                                // Do not change .image class or .image inside span in .carousel-item
                                if (
                                    !textEl.classList.contains('image') &&
                                    !(textEl.tagName === 'SPAN' && textEl.closest('.carousel-item') && textEl.classList.contains('image'))
                                ) {
                                    textEl.style.color = textColor;
                                    textEl.style.backgroundColor = '';
                                }
                            });
                            // Ensure .image class inside carousel does not get background or color changed
                            bgTarget.querySelectorAll('.image').forEach(function(imgEl) {
                                // If .image is inside a span in .carousel-item, skip
                                if (!(imgEl.tagName === 'SPAN' && imgEl.closest('.carousel-item'))) {
                                    imgEl.style.backgroundColor = '';
                                    imgEl.style.color = '';
                                }
                            });
                        }
                        // Set colorNameField to white or black for backend (for about-us and missions as well)
                        document.getElementById('colorNameField').value = textColor;
                    });
                });
            </script>
            @endauth
      </body>
</html>
