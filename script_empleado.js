function confirmar_eliminar()
{ if(confirm ("¿Esta seguro de que desea eliminar el registro?"))
  {  window.location.href='Eliminar_empleado.php?id_empleado=';
  }
  else
  { window.location.href='Empleados.php';    
  }
}