/**
 * UniLib — Signature Due Ring Component JS
 * 
 * Reusable functionality that initializes and updates SVG Due Rings.
 * Matches specifications in DESIGN.md §4.
 */

document.addEventListener('DOMContentLoaded', () => {
    initDueRings();
});

/**
 * Initializes all due rings present on the page.
 */
function initDueRings() {
    const wrappers = document.querySelectorAll('.due-ring-wrapper');
    
    wrappers.forEach(wrapper => {
        // Read data attributes with fallbacks
        const elapsed = parseFloat(wrapper.getAttribute('data-days-elapsed')) || 0;
        const max = parseFloat(wrapper.getAttribute('data-max-days')) || 14;
        const size = parseInt(wrapper.getAttribute('data-size')) || 80;
        const strokeWidth = parseInt(wrapper.getAttribute('data-stroke')) || (size > 60 ? 6 : 4);
        
        // Calculations
        const center = size / 2;
        const radius = center - (strokeWidth / 2);
        const circumference = 2 * Math.PI * radius;
        
        const remaining = max - elapsed;
        let percent = (remaining / max) * 100;
        if (percent < 0) percent = 0;
        if (percent > 100) percent = 100;
        
        const offset = circumference - (percent / 100) * circumference;
        
        // Determine status state color class
        let statusClass = 'emerald';
        if (remaining < 0) {
            statusClass = 'rose';
        } else if (remaining <= 3) {
            statusClass = 'amber';
        }
        
        // Apply status class to wrapper for styling (overdue pulse anim, etc.)
        wrapper.classList.add(statusClass);
        wrapper.style.width = `${size}px`;
        wrapper.style.height = `${size}px`;
        
        // Build the SVG structure
        const svgNamespace = "http://www.w3.org/2000/svg";
        const svg = document.createElementNS(svgNamespace, "svg");
        svg.setAttribute("class", "due-ring-svg");
        svg.setAttribute("width", size);
        svg.setAttribute("height", size);
        svg.setAttribute("viewBox", `0 0 ${size} ${size}`);
        
        // Background Circle
        const bgCircle = document.createElementNS(svgNamespace, "circle");
        bgCircle.setAttribute("class", "due-ring-bg-circle");
        bgCircle.setAttribute("cx", center);
        bgCircle.setAttribute("cy", center);
        bgCircle.setAttribute("r", radius);
        bgCircle.setAttribute("stroke-width", strokeWidth);
        
        // Progress Circle
        const progressCircle = document.createElementNS(svgNamespace, "circle");
        progressCircle.setAttribute("class", "due-ring-progress-circle");
        progressCircle.setAttribute("cx", center);
        progressCircle.setAttribute("cy", center);
        progressCircle.setAttribute("r", radius);
        progressCircle.setAttribute("stroke-width", strokeWidth);
        progressCircle.setAttribute("stroke-dasharray", circumference);
        progressCircle.setAttribute("stroke-dashoffset", offset);
        
        // Append circles to SVG
        svg.appendChild(bgCircle);
        svg.appendChild(progressCircle);
        
        // Prepend SVG inside the wrapper (so it sits behind any absolute content)
        wrapper.insertBefore(svg, wrapper.firstChild);
    });
}
