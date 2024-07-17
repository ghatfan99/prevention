
$(document).ready(function () {
  // ******************
  // this is a global variable
  var BASE_URL = $("#base_url").val();

  //fadeout alert
  window.setTimeout(function () {
    $(".alert-fadeout").fadeTo(500, 0).slideUp(500, function () {
      $(this).remove();
    });
  }, 10000);

  //sidebarCollapse
  $('#sidebarCollapse').on('click', function () {
    $('#sidebar').toggleClass('active');
  });

  // jQuery URL redirection to home page
  $(".sitename").click(function () {
    var url = $(this).attr("url");
    $(location).attr("href", url);
  });

  //summernote
  $('.summernote').summernote();

  // Enable popovers
  const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
  const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));

  //Enable tooltips
  const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
  const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));



  //auto chargement
  //triggerClick();

});

//******** debut cookie **************
function setCookieLang(cookieName, lang) {
  if (getCookie(cookieName) && getCookie(cookieName) != null) {
    //console.info(getCookie("missiongscop_session"));
    var val_cookie = getCookie(cookieName);
    if (val_cookie != lang) {
      setCookie(cookieName, lang, 365);
    } else {

    }
  } else {
    setCookie(cookieName, lang, 365);
  }
  // Recharge la page actuelle, sans utiliser le cache
  document.location.reload(true);
}

function setCookie(name, value, days) {
  //document.cookie = name + "=" + escape (value) + ";";
  var path = "";
  var domain = document.domain;
  var secure = false;
  if (days != null) {
    var date = new Date();
    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
    var expires = date.toGMTString();
  }
  else var expires = null;

  document.cookie = name + "=" + escape(value) + ";expires=" + expires + ";path=/";
}

function deleteCookie(name, value) {
  var newDate = new Date();
  newDate.setTime(newDate.getTime() - 86400000);
  document.cookie = name + "=;expires=" + newDate.toGMTString();
  //console.info(document.cookie);
}

function getCookieVal(offset) {
  var endstr = document.cookie.indexOf(";", offset);
  if (("" + endstr) == "" || endstr == -1)
    endstr = document.cookie.length;
  return unescape(document.cookie.substring(offset, endstr));
}

function getCookie(name) {
  var arg = name + "=";
  var alen = arg.length;
  var clen = document.cookie.length;
  var i = 0;
  while (i < clen) {
    var j = i + alen;
    if (document.cookie.substring(i, j) == arg)
      return getCookieVal(j);
    i = document.cookie.indexOf(" ", i) + 1;
    if (i == 0)
      break;
  }
  return null;
}
//******** fin cookie **************

function validLoggin(formObj) {
  let elementName = '';

  elementName = 'identifiant';
  if (checkStringForm(formObj, elementName) == false) {
    focusElementError(formObj, elementName);
    return false;
  }

  elementName = 'motdepasse';
  if (checkStringForm(formObj, elementName) == false) {
    focusElementError(formObj, elementName);
    return false;
  }

  return true;
}

function validAccessCas(nameform, accesscas) {
  var formObj = document.forms[nameform];
  if (formObj['identifiant'] && formObj['motdepasse'] && formObj['accesscas'] && formObj['buttonconnexion'] && formObj['buttonaccesscas']) {
    formObj['identifiant'].value = '.';
    formObj['motdepasse'].value = '.';
    formObj['accesscas'].value = accesscas;
    formObj['buttonconnexion'].click();
  }
}

function checkStringForm(formObj, id) {
  if (id == null) {
    var listeElements = formObj;
    var ValueName = formObj.value;
  } else {
    var listeElements = formObj[id];
    var ValueName = formObj[id].value;
  }

  if (ValueName != "") {
    var nouv_valeurCLASS = "validatebox-valid form-control";
    //var listeElements=formObj[id];
    //listeElements.setAttribute("class", nouv_valeurCLASS);//pour FF
    addClassValueInElement(listeElements, 'validatebox-valid');
    removeClassValueInElement(listeElements, 'validatebox-invalid');
    return true;
  }
  else {
    var nouv_valeurCLASS = "validatebox-invalid form-control";
    //var listeElements=formObj[id];
    //listeElements.setAttribute("class", nouv_valeurCLASS);//pour FF
    addClassValueInElement(listeElements, 'validatebox-invalid');
    removeClassValueInElement(listeElements, 'validatebox-valid');
    return false;
  }
}

function focusElementError(formObj, id) {
  //formObj[id].setCustomValidity("error");
  formObj[id].focus();
  formObj[id].scrollIntoView();
  scrollByFocus();
}

function scrollByFocus() {
  window.scrollBy(0, -100);
}

function removeClassValueInElement(element, classtoremove) {
  if (document.getElementById(element)) {
    element = document.getElementById(element);
  }
  if (element !== null && classtoremove != '') {
    var value_classtoremove = '';
    var newclassvalue = '';
    var classElement = element.getAttribute('class');
    if (classElement) {
      const words = classElement.split(' ');
      for (let index = 0; index < words.length; index++) {
        //newclassvalue = (words[index] != classtoremove && words[index] != '') ? (words[index] + ' ' + newclassvalue) : newclassvalue;
        //for each class name separate by space
        value_classtoremove = '';
        const words_classtoremove = classtoremove.split(' ');
        for (let index_classtoremove = 0; index_classtoremove < words_classtoremove.length; index_classtoremove++) {
          if (words[index] == words_classtoremove[index_classtoremove]) {
            value_classtoremove = words_classtoremove[index_classtoremove];
            break;
          }
        }
        newclassvalue = (words[index] != value_classtoremove && words[index] != '') ? (words[index] + ' ' + newclassvalue) : newclassvalue;
      }
    }
    element.setAttribute('class', newclassvalue);
  }
}

function addClassValueInElement(element, classtoreadd) {
  if (document.getElementById(element)) {
    element = document.getElementById(element);
  }
  if (element !== null && classtoreadd != '') {
    var value_classtoreadd = '';
    var newclassvalue = '';
    var classElement = element.getAttribute('class');
    if (classElement) {
      const words = classElement.split(' ');
      for (let index = 0; index < words.length; index++) {
        //newclassvalue = (words[index] != classtoreadd && words[index] != '') ? (words[index] + ' ' + newclassvalue) : newclassvalue;
        //for each class name separate by space
        value_classtoreadd = '';
        const words_classtoreadd = classtoreadd.split(' ');
        for (let index_classtoreadd = 0; index_classtoreadd < words_classtoreadd.length; index_classtoreadd++) {
          if (words[index] == words_classtoreadd[index_classtoreadd]) {
            value_classtoreadd = words_classtoreadd[index_classtoreadd];
            break;
          }
        }
        newclassvalue = (words[index] != value_classtoreadd && words[index] != '') ? (words[index] + ' ' + newclassvalue) : newclassvalue;
      }
    }
    element.setAttribute('class', newclassvalue + ' ' + classtoreadd);
  }
}

function hasClassValueInElement(element, classtosearch) {
  if (document.getElementById(element)) {
    element = document.getElementById(element);
  }
  var result = false;
  if (element !== null) {
    var classElement = element.getAttribute('class');
    const words = classElement.split(' ');
    for (let index = 0; index < words.length; index++) {
      result = (words[index] == classtosearch && words[index] != '') ? true : result;
    }
  }
  return result;
}