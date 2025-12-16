function confirmar_eliminar
(){ if(confirm ("¿Esta seguro de que desea eliminar el registro?"))
  {  window.location.href='Eliminar_cliente.php?id_cliente=';
  }
  else
  { window.location.href='Clientes.php';    
  }
}