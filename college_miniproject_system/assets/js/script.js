function validateTeamForm(){
  const memberNames = document.querySelectorAll('input[name="member_name[]"]');
  const memberEnrollments = document.querySelectorAll('input[name="member_enrollment[]"]');
  const memberDepartments = document.querySelectorAll('input[name="member_department[]"]');
  let validMembers = 0;

  memberNames.forEach((input, index) => {
    const name = input.value.trim();
    const enrollment = memberEnrollments[index] ? memberEnrollments[index].value.trim() : '';
    const department = memberDepartments[index] ? memberDepartments[index].value.trim() : '';

    if(name !== '' && enrollment !== '' && department !== ''){
      validMembers++;
    }
  });

  if(validMembers < 3){
    alert('Please fill name, enrollment number, and department for all 3 team members.');
    return false;
  }

  return true;
}
