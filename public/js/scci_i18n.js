(function () {
  var lang = localStorage.getItem('scci-lang') || 'es';
  var dict = {
    'Dashboard': 'Dashboard',
    'Inteligencia Comercial': 'Business Intelligence',
    'Panel comercial': 'Business panel',
    'Indicadores': 'KPIs',
    'Scoring de proveedores': 'Supplier scoring',
    'Agentes de IA': 'AI Agents',
    'Asistente IA': 'AI Assistant',
    'Anomalías e IA': 'Anomalies & AI',
    'Autocorrección IA': 'AI Autocorrection',
    'Duplicados IA': 'AI Duplicates',
    'Importación inteligente': 'Smart import',
    'Solicitudes': 'Requests',
    'Lista de Solicitudes': 'Request list',
    'Contratos': 'Contracts',
    'Lista de Contratos': 'Contract list',
    'Asignaciones': 'Assignments',
    'Logística': 'Logistics',
    'Contenedores': 'Containers',
    'Bills of Lading': 'Bills of Lading',
    'Navieras': 'Shipping lines',
    'Puertos de Carga': 'Load ports',
    'Reportes Generales': 'General reports',
    'Clientes y Proveedores': 'Clients & Suppliers',
    'Lista Proveedores': 'Supplier list',
    'Usuarios': 'Users',
    'Auditoria': 'Audit',
    'Documentos': 'Documents',
    'Vencimientos': 'Expirations',
    'Manual': 'Manual',
    'Mi Perfil': 'My profile',
    'Cerrar Sesión': 'Log out',
    'Mi trabajo': 'My work',
    'Aprobaciones': 'Approvals',
    'Guardar': 'Save',
    'Cancelar': 'Cancel',
    'Volver': 'Back',
    'Filtrar': 'Filter',
    'Limpiar': 'Clear',
    'Buscar': 'Search',
    'Nuevo': 'New',
    'Editar': 'Edit',
    'Eliminar': 'Delete',
    'Ver': 'View',
    'Estado': 'Status',
    'Fecha': 'Date',
    'Acciones': 'Actions',
    'Total': 'Total',
    'Aprobado': 'Approved',
    'Rechazado': 'Rejected',
    'Pendiente': 'Pending'
  };
  if (lang !== 'en') return;
  var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
  var node;
  while ((node = walker.nextNode())) {
    var txt = node.nodeValue.trim();
    if (dict[txt]) node.nodeValue = node.nodeValue.replace(txt, dict[txt]);
  }
})();
