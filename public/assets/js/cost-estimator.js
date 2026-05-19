// public/assets/js/cost-estimator.js

document.addEventListener('DOMContentLoaded', () => {
    // Estimator Logic Here
    console.log("Cost estimator initialized");
});

function calculateRolls(roomW, roomH, rollWidthCm, rollLengthM, patternRepeatCm, doors, windows) {
    const productPrice = 299; // Mock price
    const wallPerimeter   = 2 * (roomW + roomH);        
    const doorArea        = doors   * (0.9 * 2.1);      
    const windowArea      = windows * (1.2 * 1.2);      
    const netWallArea     = (wallPerimeter * roomH) - doorArea - windowArea;
    
    const patternRepeatM  = patternRepeatCm / 100;
    const usableHeight    = roomH + patternRepeatM;     
    const stripsPerRoll   = Math.floor(rollLengthM / usableHeight);
    const rollWidthM      = rollWidthCm / 100;
    const areaPerRoll     = stripsPerRoll * rollWidthM * roomH;
    
    const rollsExact      = netWallArea / areaPerRoll;
    const rollsNeeded     = Math.ceil(rollsExact * 1.10);
    
    return {
      netArea:    netWallArea.toFixed(2),
      rolls:      rollsNeeded,
      totalPrice: (rollsNeeded * productPrice).toFixed(2),
      coverage:   Math.min(100, ((rollsNeeded * areaPerRoll) / netWallArea * 100)).toFixed(0)
    };
  }
