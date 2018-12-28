$vsTime = {
    isTimeSetup: false,
    currentHours: 0,
    currentMinutes: 0,
    currentSeconds: 0,
    run: function($selector, $inputTime) {
        // Timer
        setInterval(function() {
            if(false == $vsTime.isTimeSetup) {
                let $currentTime = new Date($inputTime);
                $vsTime.currentHours = $currentTime.getHours();
                $vsTime.currentMinutes = $currentTime.getMinutes();
                $vsTime.currentSeconds = $currentTime.getSeconds();

                $vsTime.isTimeSetup = true;
            } else {
                $vsTime.currentSeconds++;
                if($vsTime.currentSeconds >= 60) {
                    $vsTime.currentSeconds = 0;
                    $vsTime.currentMinutes++;
                }
                if($vsTime.currentMinutes >= 60) {
                    $vsTime.currentMinutes = 0;
                    $vsTime.currentHours++;
                }
            }

            // Add leading zeros
            let $seconds = ($vsTime.currentSeconds < 10 ? "0" : "") + $vsTime.currentSeconds;
            let $minutes = ($vsTime.currentMinutes < 10 ? "0" : "") + $vsTime.currentMinutes;
            let $hours = ($vsTime.currentHours < 10 ? "0" : "") + $vsTime.currentHours;

            // Compose the string for display
            let $currentTimeString = $hours + ":" + $minutes + ":" + $seconds;
            $selector.html($currentTimeString);
        }, 1000);
    }
}
