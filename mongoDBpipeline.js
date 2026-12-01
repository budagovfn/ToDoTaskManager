db.task.aggregate([
  {
    $lookup: {
      from: 'users',
      localField: 'idUser',
      foreignField: 'idUser',
      as: 'user'
    }
  },
  { $unwind: { path: '$user' } },
  {
    $lookup: {
      from: 'priority',
      localField: 'idPriority',
      foreignField: 'idPriority',
      as: 'priority'
    }
  },
  { $unwind: { path: '$priority' } },
  {
    $lookup: {
      from: 'status',
      localField: 'idStatus',
      foreignField: 'idStatus',
      as: 'status'
    }
  },
  { $unwind: { path: '$status' } },
  {
    $lookup: {
      from: 'type',
      localField: 'idType',
      foreignField: 'idType',
      as: 'type'
    }
  },
  { $unwind: { path: '$type' } },
  {
    $lookup: {
      from: 'category',
      localField: 'idCategory',
      foreignField: 'idCategory',
      as: 'category'
    }
  },
  { $unwind: { path: '$category' } },
  {
    $project: {
      _id: 0,
      idTask: 1,
      Deadline: 1,
      place_of_action: 1,
      task_description: 1,
      'user.fName': 1,
      'user.lName': 1,
      'priority.isUrgent': 1,
      'priority.isImportant': 1,
      'status.status': 1,
      'type.type': 1,
      'category.category': 1
    }
  }
]);