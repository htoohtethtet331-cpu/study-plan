document.addEventListener('DOMContentLoaded', () => {
    
    // Feature 2: MCQ Logic
    const mcqContainers = document.querySelectorAll('.mcq-container');
    mcqContainers.forEach(container => {
        const correctAns = container.getAttribute('data-correct');
        const options = container.querySelectorAll('.quiz-option');
        const feedback = container.querySelector('.feedback');
        
        options.forEach(opt => {
            opt.addEventListener('click', () => {
                // Remove existing classes
                options.forEach(o => { o.classList.remove('correct', 'wrong'); o.style.pointerEvents = 'none'; });
                
                const selectedAns = opt.getAttribute('data-ans');
                if(selectedAns === correctAns) {
                    opt.classList.add('correct');
                    feedback.textContent = 'မှန်ကန်ပါသည်။ အလွန်တော်ပါတယ်။';
                    feedback.style.color = 'var(--success)';
                } else {
                    opt.classList.add('wrong');
                    // Highlight correct one
                    container.querySelector(`.quiz-option[data-ans="${correctAns}"]`).classList.add('correct');
                    feedback.textContent = 'မှားယွင်းနေပါသည်။ သင်ခန်းစာကို ပြန်လည်လေ့လာပြီး ထပ်မံကြိုးစားကြည့်ပါ။';
                    feedback.style.color = 'var(--danger)';
                }
                feedback.style.display = 'block';
            });
        });
    });

    // Feature 3: Sequence Logic
    const sortableLists = document.querySelectorAll('.sortable-list');
    sortableLists.forEach(list => {
        // Initialize SortableJS
        new Sortable(list, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            onStart: function(evt) {
                const items = list.querySelectorAll('.sortable-item');
                items.forEach(item => {
                    item.style.border = '';
                    item.style.backgroundColor = '';
                });
            }
        });
    });

    const seqContainers = document.querySelectorAll('.sequence-container');
    seqContainers.forEach(container => {
        const btn = container.querySelector('.check-sequence-btn');
        const feedback = container.querySelector('.seq-feedback');
        const correctJson = container.getAttribute('data-correct');
        const correctArr = JSON.parse(correctJson);

        btn.addEventListener('click', () => {
            const items = container.querySelectorAll('.sortable-item');
            let currentArr = [];
            items.forEach(item => {
                currentArr.push(item.getAttribute('data-step'));
            });

            // Compare arrays
            let isCorrect = true;
            for(let i=0; i<correctArr.length; i++) {
                const itemEl = items[i];
                if(currentArr[i] !== correctArr[i]) {
                    isCorrect = false;
                    itemEl.style.border = '2px solid var(--danger)';
                    itemEl.style.backgroundColor = 'rgba(239, 68, 68, 0.1)';
                } else {
                    itemEl.style.border = '2px solid var(--success)';
                    itemEl.style.backgroundColor = 'rgba(16, 185, 129, 0.1)';
                }
            }

            if(isCorrect) {
                feedback.textContent = 'အစီအစဉ် မှန်ကန်ပါသည်။ အလွန်တော်ပါတယ်။';
                feedback.style.color = 'var(--success)';
                container.style.border = '2px solid var(--success)';
            } else {
                feedback.textContent = 'အချို့အဆင့်များ မှားယွင်းနေပါသည်။ အနီရောင်ပြထားသော အဆင့်များကို ပြန်လည် စီစဉ်ကြည့်ပါ။';
                feedback.style.color = 'var(--danger)';
                container.style.border = '2px solid var(--danger)';
            }
            feedback.style.display = 'block';
        });
    });

    // Theme Toggle Logic
    const themeToggleBtn = document.getElementById('theme-toggle');
    if (themeToggleBtn) {
        // Set initial icon based on localStorage
        if (localStorage.getItem('theme') !== 'dark') {
            themeToggleBtn.innerHTML = '<i class="fa-solid fa-sun" style="color: #F59E0B;"></i> Change Theme';
        } else {
            themeToggleBtn.innerHTML = '<i class="fa-solid fa-moon"></i> Change Theme';
        }

        themeToggleBtn.addEventListener('click', () => {
            const isLightMode = document.documentElement.classList.toggle('light-mode');
            if (isLightMode) {
                localStorage.setItem('theme', 'light');
                themeToggleBtn.innerHTML = '<i class="fa-solid fa-sun" style="color: #F59E0B;"></i> Change Theme';
            } else {
                localStorage.setItem('theme', 'dark');
                themeToggleBtn.innerHTML = '<i class="fa-solid fa-moon"></i> Change Theme';
            }
        });
    }

    // Drawer Logic
    const drawerOpenBtn = document.getElementById('drawer-open-btn');
    const drawerCloseBtn = document.getElementById('drawer-close-btn');
    const drawer = document.getElementById('drawer');
    const drawerOverlay = document.getElementById('drawer-overlay');

    if (drawerOpenBtn && drawer && drawerOverlay) {
        function openDrawer() {
            drawer.classList.add('active');
            drawerOverlay.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }

        function closeDrawer() {
            drawer.classList.remove('active');
            drawerOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        // Draggable FAB Logic
        let isDragging = false, isDrag = false;
        let currentX = 0, currentY = 0, initialX = 0, initialY = 0, xOffset = 0, yOffset = 0;
        let startClientX = 0, startClientY = 0;

        const savedPos = localStorage.getItem('fabPosition');
        if (savedPos) {
            const pos = JSON.parse(savedPos);
            xOffset = pos.x;
            yOffset = pos.y;
            currentX = xOffset;
            currentY = yOffset;
            drawerOpenBtn.style.transform = `translate3d(${xOffset}px, ${yOffset}px, 0)`;
        }

        function dragStart(e) {
            if (e.target === drawerOpenBtn || drawerOpenBtn.contains(e.target)) {
                if (e.type === 'touchstart') {
                    initialX = e.touches[0].clientX - xOffset;
                    initialY = e.touches[0].clientY - yOffset;
                    startClientX = e.touches[0].clientX;
                    startClientY = e.touches[0].clientY;
                } else {
                    initialX = e.clientX - xOffset;
                    initialY = e.clientY - yOffset;
                    startClientX = e.clientX;
                    startClientY = e.clientY;
                }
                isDragging = true;
                isDrag = false;
                drawerOpenBtn.style.transition = "none";
            }
        }

        function drag(e) {
            if (isDragging) {
                e.preventDefault();
                let clientX, clientY;
                if (e.type === 'touchmove') {
                    clientX = e.touches[0].clientX;
                    clientY = e.touches[0].clientY;
                } else {
                    clientX = e.clientX;
                    clientY = e.clientY;
                }
                
                if (Math.abs(clientX - startClientX) > 5 || Math.abs(clientY - startClientY) > 5) {
                    isDrag = true;
                }

                currentX = clientX - initialX;
                currentY = clientY - initialY;
                xOffset = currentX;
                yOffset = currentY;

                drawerOpenBtn.style.transform = `translate3d(${currentX}px, ${currentY}px, 0)`;
            }
        }

        function dragEnd(e) {
            if (!isDragging) return;
            initialX = currentX;
            initialY = currentY;
            isDragging = false;
            drawerOpenBtn.style.transition = ""; 
            localStorage.setItem('fabPosition', JSON.stringify({x: xOffset, y: yOffset}));
        }

        document.addEventListener('mousedown', dragStart);
        document.addEventListener('mousemove', drag);
        document.addEventListener('mouseup', dragEnd);
        
        document.addEventListener('touchstart', dragStart, {passive: false});
        document.addEventListener('touchmove', drag, {passive: false});
        document.addEventListener('touchend', dragEnd);

        drawerOpenBtn.addEventListener('click', (e) => {
            if (isDrag) {
                e.preventDefault();
                e.stopPropagation();
            } else {
                openDrawer();
            }
        });

        drawerCloseBtn.addEventListener('click', closeDrawer);
        drawerOverlay.addEventListener('click', closeDrawer);
    }

});
