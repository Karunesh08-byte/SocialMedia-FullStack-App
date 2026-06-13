let CURRENT_USER_ID = localStorage.getItem('instaclone_user_id');
let CURRENT_USERNAME = localStorage.getItem('instaclone_username');

const authContainer = document.getElementById('auth-container');
const mainApp = document.getElementById('main-app');
const loginForm = document.getElementById('loginForm');
const signupForm = document.getElementById('signupForm');
const authToggleText = document.getElementById('authToggleText');
const displayUsername = document.getElementById('displayUsername');
const logoutBtn = document.getElementById('logoutBtn');

let isLoginView = true;

function checkAuth() {
    if (authContainer && mainApp) {
        if (CURRENT_USER_ID) {
            authContainer.style.display = 'none';
            mainApp.style.display = 'block';
            if(displayUsername) displayUsername.innerText = CURRENT_USERNAME;
        } else {
            authContainer.style.display = 'flex';
            mainApp.style.display = 'none';
        }
    }
    
    if (document.getElementById('feed') || document.getElementById('userPosts')) {
        loadPosts(); 
    }
}

function toggleAuthView() {
    if (!loginForm || !signupForm || !authToggleText) return;
    isLoginView = !isLoginView;
    if (isLoginView) {
        loginForm.style.display = 'block';
        signupForm.style.display = 'none';
        authToggleText.innerHTML = `Don't have an account? <span id="toggleAuthBtn" class="toggle-link" style="color: #cc2366; font-weight: 600; cursor: pointer;">Sign up</span>`;
    } else {
        loginForm.style.display = 'none';
        signupForm.style.display = 'block';
        authToggleText.innerHTML = `Have an account? <span id="toggleAuthBtn" class="toggle-link" style="color: #cc2366; font-weight: 600; cursor: pointer;">Log in</span>`;
    }
    const tBtn = document.getElementById('toggleAuthBtn');
    if(tBtn) tBtn.addEventListener('click', toggleAuthView);
}

const initialToggleBtn = document.getElementById('toggleAuthBtn');
if (initialToggleBtn) {
    initialToggleBtn.addEventListener('click', toggleAuthView);
}

if (signupForm) {
    signupForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(signupForm);
        const data = Object.fromEntries(formData.entries());

        fetch('/dashboard/socialmedia/api/register.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert("Account created successfully! Please log in.");
                toggleAuthView(); 
                signupForm.reset();
            } else {
                alert(data.message);
            }
        })
        .catch(err => console.error('Registration Error:', err));
    });
}

if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(loginForm);
        const data = Object.fromEntries(formData.entries());

        fetch('/dashboard/socialmedia/api/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                localStorage.setItem('instaclone_user_id', data.user_id);
                localStorage.setItem('instaclone_username', data.username);
                CURRENT_USER_ID = data.user_id;
                CURRENT_USERNAME = data.username;
                loginForm.reset();
                checkAuth(); 
            } else {
                alert(data.message);
            }
        })
        .catch(err => console.error('Login Error:', err));
    });
}

if(logoutBtn) {
    logoutBtn.addEventListener('click', () => {
        localStorage.removeItem('instaclone_user_id');
        localStorage.removeItem('instaclone_username');
        CURRENT_USER_ID = null;
        CURRENT_USERNAME = null;
        checkAuth(); 
    });
}

// SCANNER ABSOLUTE RUNTIME STANDALONE OVERLAY CALLS
window.openUploadModal = function() {
    const modal = document.getElementById('uploadModal');
    if (modal) {
        modal.style.display = 'flex';
    } else {
        console.error('Modal element #uploadModal not found on this page hierarchy.');
    }
};

window.closeUploadModal = function() {
    const modal = document.getElementById('uploadModal');
    const form = document.getElementById('uploadForm');
    if (modal) {
        modal.style.display = 'none';
        if (form) form.reset();
    }
};

// Auto assign listener tracking triggers on form wrapper context
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        const uploadFormReset = document.getElementById('uploadForm');
        if (uploadFormReset) {
            uploadFormReset.onsubmit = null;
            uploadFormReset.onsubmit = (e) => {
                e.preventDefault(); 
                const formData = new FormData(uploadFormReset);
                formData.append('username', CURRENT_USERNAME); 
                
                const submitBtn = uploadFormReset.querySelector('.modal-btn');
                if(submitBtn) submitBtn.innerText = "Sharing..."; 
                
                fetch('/dashboard/socialmedia/api/upload.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(submitBtn) submitBtn.innerText = "Share";
                    if(data.success) {
                        const modal = document.getElementById('uploadModal');
                        if (modal) modal.style.display = 'none';
                        uploadFormReset.reset();
                        loadPosts(); 
                    } else {
                        alert("Error: " + data.message);
                    }
                })
                .catch(error => {
                    if(submitBtn) submitBtn.innerText = "Share";
                    alert("Server connection failed");
                });
            };
        }
    }, 400);
});

function loadPosts() {
    const feeds = document.querySelectorAll('#feed');
    const activeFeed = feeds.length > 1 ? feeds[1] : feeds[0];
    const profileGrid = document.getElementById('userPosts');
    const profileHeaderName = document.getElementById('profileUsername');

    if (!activeFeed && !profileGrid) return;

    const urlParams = new URLSearchParams(window.location.search);
    let targetUser = urlParams.get('user');

    if (!targetUser && profileHeaderName) {
        const headerText = profileHeaderName.innerText.trim();
        if (headerText && headerText !== "Loading...") {
            targetUser = headerText;
        }
    }

    if (!targetUser) {
        targetUser = CURRENT_USERNAME || localStorage.getItem('instaclone_username');
    }

    if (profileGrid && profileHeaderName && targetUser) {
        profileHeaderName.innerText = targetUser;
    }

    fetch('/dashboard/socialmedia/api/fetch_posts.php?nocache=' + new Date().getTime())
    .then(response => response.json())
    .then(posts => {
        if (posts && posts.error) {
            if (profileGrid) profileGrid.innerHTML = `<p style="grid-column: span 3; text-align: center; color: #ff4d4d; padding: 20px;">Backend Error: ${posts.error}</p>`;
            return;
        }

        if (!Array.isArray(posts)) {
            posts = (typeof posts === 'object' && posts !== null) ? Object.values(posts) : [];
        }

        if (profileGrid) {
            profileGrid.innerHTML = '';
            
            if (!targetUser) {
                profileGrid.innerHTML = '<p style="grid-column: span 3; text-align: center; margin-top:20px; color:#8e8e8e;">User session error.</p>';
                return;
            }

            const userPosts = posts.filter(p => p && p.user_id && p.user_id.toLowerCase().trim() === targetUser.toLowerCase().trim());
            
            const postCountBadge = document.getElementById('totalPostCount');
            if (postCountBadge) {
                postCountBadge.innerText = userPosts.length;
            }

            const followBtn = document.getElementById('followBtn');
            const editBtn = document.getElementById('editProfileBtn');
            const sessionUser = (CURRENT_USERNAME || localStorage.getItem('instaclone_username') || '').toLowerCase().trim();
            const activeProfile = targetUser.toLowerCase().trim();

            if (followBtn && editBtn) {
                if (sessionUser === activeProfile) {
                    followBtn.style.display = 'none';
                    editBtn.style.display = 'inline-block';
                } else {
                    followBtn.style.display = 'inline-block';
                    editBtn.style.display = 'none';
                }
            }

            if (userPosts.length === 0) {
                profileGrid.innerHTML = '<p style="grid-column: span 3; text-align: center; margin-top:20px; color:#8e8e8e;">No posts yet.</p>';
                return;
            }

            userPosts.forEach(post => {
                if (!post || !post.image_url) return;
                const img = document.createElement('img');
                img.src = '/dashboard/socialmedia/' + post.image_url;
                img.classList.add('grid-post-item');
                img.onclick = () => openModal(img.src);
                profileGrid.appendChild(img);
            });
        }

        if (activeFeed) {
            activeFeed.innerHTML = ''; 

            if (posts.length === 0) {
                activeFeed.innerHTML = '<p style="text-align: center; margin-top:50px; color:#8e8e8e;">No posts yet. Be the first to post!</p>';
                return;
            }

            posts.forEach(post => {
                if (!post || !post.image_url) return; 

                const isLiked = post.likes && post.likes.includes(CURRENT_USERNAME);
                const heartFill = isLiked ? '#ff3040' : 'none';
                const heartStroke = isLiked ? '#ff3040' : '#262626';
                const likesCount = post.likes ? post.likes.length : 0;

                let commentsHTML = '';
                if (post.comments && post.comments.length > 0) {
                    post.comments.forEach(comment => {
                        commentsHTML += `
                            <div class="comment-line">
                                <span class="comment-user">${comment.user_id}</span>${comment.text}
                            </div>
                        `;
                    });
                }

                const deleteBtnHTML = post.user_id === CURRENT_USERNAME ? `
                    <button class="delete-btn" onclick="deletePost('${post.post_id}')" title="Delete Post">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                    </button>
                ` : '';
                
                const postHTML = `
                    <div class="post" data-postid="${post.post_id}">
                        <div class="post-header">
                            <div class="profile-pic"><div class="profile-pic-inner"></div></div>
                            <a href="/dashboard/socialmedia/profile.php?user=${encodeURIComponent(post.user_id)}" class="post-user-link" style="text-decoration: none; color: inherit; font-weight: 600; cursor: pointer;">
                                ${post.user_id}
                            </a>
                            ${deleteBtnHTML}
                        </div>
                        <img src="/dashboard/socialmedia/${post.image_url}" class="post-img">
                        <div class="post-actions">
                            <button class="action-btn like-btn" onclick="toggleLike('${post.post_id}', this)">
                                <svg viewBox="0 0 24 24" fill="${heartFill}" stroke="${heartStroke}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                            </button>
                            <button class="action-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="likes-count"><span class="count-val">${likesCount}</span> likes</div>
                        <div class="caption-container">
                            <span class="caption-user">
                                <a href="/dashboard/socialmedia/profile.php?user=${encodeURIComponent(post.user_id)}" style="text-decoration: none; color: inherit; font-weight: 600;">${post.user_id}</a>
                            </span>${post.caption}
                        </div>
                        <div class="comments-container">
                            ${commentsHTML}
                        </div>
                        <div class="timestamp">${new Date(post.timestamp).toLocaleDateString('en-US', {month: 'short', day: 'numeric'})}</div>
                        <form class="add-comment-form" onsubmit="addComment(event, '${post.post_id}')">
                            <input type="text" class="comment-input" placeholder="Add a comment..." required>
                            <button type="submit" class="comment-submit">Post</button>
                        </form>
                    </div>
                `;
                activeFeed.innerHTML += postHTML;
            });
        }
    })
    .catch(error => console.error('Fetch Processing Connection Error:', error));
}

function toggleLike(postId, btnElement) {
    fetch('/dashboard/socialmedia/api/like_post.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ post_id: postId, username: CURRENT_USERNAME })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            const postDiv = btnElement.closest('.post');
            const countSpan = postDiv.querySelector('.count-val');
            countSpan.innerText = data.likes;
            
            const svgEl = btnElement.querySelector('svg');
            if (svgEl.getAttribute('fill') === '#ff3040') {
                svgEl.setAttribute('fill', 'none');
                svgEl.setAttribute('stroke', '#262626');
            } else {
                svgEl.setAttribute('fill', '#ff3040');
                svgEl.setAttribute('stroke', '#ff3040');
            }
        }
    })
    .catch(error => console.error('Like Error:', error));
}

function addComment(event, postId) {
    event.preventDefault(); 
    const form = event.target;
    const input = form.querySelector('.comment-input');
    const commentText = input.value;
    if(!commentText.trim()) return;

    fetch('/dashboard/socialmedia/api/add_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ post_id: postId, comment_text: commentText, username: CURRENT_USERNAME })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            loadPosts(); 
        } else {
            alert('Failed to add comment: ' + data.message);
        }
    })
    .catch(error => console.error('Comment Error:', error));
}

function deletePost(postId) {
    if(!confirm("Are you sure you want to delete this post?")) return;
    fetch('/dashboard/socialmedia/api/delete_post.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ post_id: postId })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            loadPosts(); 
        } else {
            alert('Failed to delete post: ' + data.message);
        }
    })
    .catch(error => console.error('Delete Error:', error));
}

function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
}

if(localStorage.getItem('darkMode') === 'true') {
    document.body.classList.add('dark-mode');
}

function openModal(imgSrc) {
    const modal = document.getElementById('postModal');
    const modalImg = document.getElementById('modalImg');
    if(modal && modalImg) {
        modalImg.src = imgSrc;
        modal.style.display = 'flex';
    }
}

function closeModal() {
    const modal = document.getElementById('postModal');
    if(modal) modal.style.display = 'none';
}

checkAuth();