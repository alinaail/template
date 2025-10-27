<div class="lg:col-span-8">
    <div class="p-6 rounded-md shadow-sm bg-white">
        <form method="POST" action="{{ route('contact.send') }}" name="myForm" id="myForm" onsubmit="return handleFormSubmit(event)">
            @csrf
            <p class="mb-0" id="error-msg"></p>
            <div id="simple-msg"></div>
            <div class="grid lg:grid-cols-12 lg:gap-6">
                <div class="lg:col-span-6 mb-5">
                    <input name="name" id="name" type="text" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-orange-600/50 bg-white rounded h-10 outline-none" style="color: #1e293b !important;" placeholder="Name :">
                </div>

                <div class="lg:col-span-6 mb-5">
                    <input name="email" id="email" type="email" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-orange-600/50 bg-white rounded h-10 outline-none" style="color: #1e293b !important;" placeholder="Email :">
                </div><!--end col-->
            </div>

            <div class="grid grid-cols-1">
                <div class="mb-5">
                    <input name="subject" id="subject" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-orange-600/50 bg-white rounded h-10 outline-none" style="color: #1e293b !important;" placeholder="Subject :">
                </div>

                <div class="mb-5">
                    <textarea name="comments" id="comments" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-orange-600/50 bg-white rounded h-28 outline-none textarea" style="color: #1e293b !important;" placeholder="Message :"></textarea>
                </div>
            </div>
            <button type="submit" id="submit" name="send" class="btn bg-orange-600 hover:bg-orange-700 border-orange-600 hover:border-orange-700 text-white rounded-md h-11 justify-center flex items-center">Send Message</button>
        </form>
        
        <!-- Contact Form JavaScript -->
        <script>
        function handleFormSubmit(event) {
            event.preventDefault();
            
            // Get form data
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value.trim();
            const comments = document.getElementById('comments').value.trim();
            
            // Clear previous messages
            document.getElementById('error-msg').innerHTML = '';
            document.getElementById('simple-msg').innerHTML = '';
            
            // Validate form
            if (!name) {
                showError('Please enter your name');
                return false;
            }
            if (!email) {
                showError('Please enter your email');
                return false;
            }
            if (!subject) {
                showError('Please enter a subject');
                return false;
            }
            if (!comments) {
                showError('Please enter a message');
                return false;
            }
            
            // Send AJAX request
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route("contact.send") }}', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            document.getElementById('simple-msg').innerHTML = response.message;
                            document.getElementById('myForm').reset();
                        } catch (e) {
                            showError('Error processing response');
                        }
                    } else {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            showError(response.message || 'Server error occurred');
                        } catch (e) {
                            showError('Network error occurred');
                        }
                    }
                }
            };
            
            // Prepare and send data
            const formData = new URLSearchParams();
            formData.append('name', name);
            formData.append('email', email);
            formData.append('subject', subject);
            formData.append('comments', comments);
            
            xhr.send(formData.toString());
            return false;
        }
        
        function showError(message) {
            document.getElementById('error-msg').innerHTML = '<div class="alert alert-warning error_message" style="background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 10px; border-radius: 4px; margin: 10px 0;">' + message + '</div>';
        }
        </script>
    </div>
</div>

<div class="lg:col-span-4">
    <div class="lg:ms-8">
        <div class="flex">
            <div class="icons text-center mx-auto">
                <i class="uil uil-phone block rounded text-2xl mb-0 text-red-600"></i>
            </div>

            <div class="flex-1 ms-6">
                <h5 class="text-slate-500 text-lg mb-2 font-medium">Phone</h5>
                <a href="tel:+9603336875" class="text-slate-400 hover:text-red-600 transition-colors">+960 333-6875</a>
            </div>
        </div>

        <div class="flex mt-4">
            <div class="icons text-center mx-auto">
                <i class="uil uil-envelope block rounded text-2xl mb-0 text-red-600"></i>
            </div>

            <div class="flex-1 ms-6">
                <h5 class="text-slate-500 text-lg mb-2 font-medium">Email</h5>
                <a href="mailto:info@redwavemaldives.com" class="text-slate-400 hover:text-red-600 transition-colors">info@redwavemaldives.com</a>
            </div>
        </div>

        <div class="flex mt-4">
            <div class="icons text-center mx-auto">
                <i class="uil uil-map-marker block rounded text-2xl mb-0 text-red-600"></i>
            </div>

            <div class="flex-1 ms-6">
                <h5 class="text-lg mb-2 font-medium text-slate-500">Location</h5>
                <p class="text-slate-400 mb-2">Redwave Head Office<br>Fashan, Thandiraiyma Goalhi<br>20036 Male, Maldives</p>
            </div>
        </div>
    </div>
</div>