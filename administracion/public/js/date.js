function difference(dateStart, dateEnd=null){
    if (dateEnd===null) {
        dateEnd = new Date();
    }
    dateStart = new Date(dateStart);
    var diff = dateEnd.getTime() - dateStart.getTime();
    var msec = diff;
    var hh = Math.floor(msec / 1000 / 60 / 60);
    msec -= hh * 1000 * 60 * 60;
    var mm = Math.floor(msec / 1000 / 60);
    msec -= mm * 1000 * 60;
    var ss = Math.floor(msec / 1000);
    msec -= ss * 1000;  
    return hh + ":" + mm + ":" + ss;
}