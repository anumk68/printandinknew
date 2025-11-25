const filterItems = document.querySelectorAll('.filter-item');

filterItems.forEach(item => {
  const header = item.querySelector('.filter-header');
  
  header.addEventListener('click', () => {
    filterItems.forEach(i => {
      if (i !== item) {
        i.classList.remove('active');
      }
    });

    item.classList.toggle('active');
  });
});



// price range '

const minRange = document.getElementById('min-range');
const maxRange = document.getElementById('max-range');
const minInput = document.getElementById('min-input');
const maxInput = document.getElementById('max-input');
const minTooltip = document.getElementById('min-tooltip');
const maxTooltip = document.getElementById('max-tooltip');
const rangeSlider = document.querySelector('.range-slider');

function updateSlider() {
  let minVal = parseInt(minRange.value);
  let maxVal = parseInt(maxRange.value);

  if (maxVal - minVal < 1) {
    if (event.target.id === 'min-range') {
      minRange.value = maxVal - 1;
    } else {
      maxRange.value = minVal + 1;
    }
    minVal = parseInt(minRange.value);
    maxVal = parseInt(maxRange.value);
  }

  minInput.value = minVal;
  maxInput.value = maxVal;
  minTooltip.textContent = '$' + minVal;
  maxTooltip.textContent = '$' + maxVal;

  const rangeMin = parseInt(minRange.min);
  const rangeMax = parseInt(maxRange.max);
  const minPercent = ((minVal - rangeMin) / (rangeMax - rangeMin)) * 100;
  const maxPercent = ((maxVal - rangeMin) / (rangeMax - rangeMin)) * 100;

  rangeSlider.style.setProperty('--min', minPercent + '%');
  rangeSlider.style.setProperty('--max', maxPercent + '%');
  rangeSlider.style.background = `linear-gradient(to right, #e5e5e5 ${minPercent}%, #e74c3c ${minPercent}%, #e74c3c ${maxPercent}%, #e5e5e5 ${maxPercent}%)`;
}

minRange.addEventListener('input', updateSlider);
maxRange.addEventListener('input', updateSlider);

minInput.addEventListener('change', () => {
  minRange.value = minInput.value;
  updateSlider();
});
maxInput.addEventListener('change', () => {
  maxRange.value = maxInput.value;
  updateSlider();
});

updateSlider();


const switchLayoutItems = document.querySelectorAll('.w-32');
const switchBtn1 = document.querySelector('.switch-btn-span1'); // Full Width
const switchBtn2 = document.querySelector('.switch-btn-span2'); // Small Width

document.addEventListener('DOMContentLoaded', () => {
    const savedLayout = localStorage.getItem('layout');
    if (savedLayout === 'full') {
        applyFullWidth();
    } else if (savedLayout === 'small') {
        applySmallWidth();
    }
});

function applyFullWidth() {
    switchLayoutItems.forEach(item => {
        item.style.display = "flex";
        item.style.width = "100%";
    });

    // Active button styles
    switchBtn1.classList.add('add-active1');
    switchBtn2.classList.remove('add-active1');

    // Save layout in local storage
    localStorage.setItem('layout', 'full');
}

function applySmallWidth() {
    switchLayoutItems.forEach(item => {
        item.style.display = "block";
        item.style.width = "32%";
    });

    switchBtn2.classList.add('add-active1');
    switchBtn1.classList.remove('add-active1');

    localStorage.setItem('layout', 'small');
}

// Event listeners
switchBtn1.addEventListener('click', applyFullWidth);
switchBtn2.addEventListener('click', applySmallWidth);
