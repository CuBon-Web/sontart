import {HTTP} from '../../core/plugins/http'
import CONSTANTS from '../../core/utils/constants';


export const addEvent = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/event/create',opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const listEvent = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/event/list',opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const destroyCateEvent  = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/event/category/delete/'+ opt.id).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const deleteEvent = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/event/delete/'+opt.id).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};

export const bulkDeleteEvents = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/event/bulk-delete', opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        });
    });
};

export const bulkUpdateEventStatus = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/event/bulk-status', opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        });
    });
};

export const bulkDuplicateEvents = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/event/bulk-duplicate', opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        });
    });
};
export const detailEvent = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/event/edit/'+ opt.id).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
}
export const listCateEvent = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/event/category/list',opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};

export const getInfoCateEvent  = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/event/category/edit/'+ opt.id).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};

export const saveCategoryEvent = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/event/category/add',opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const listTypeEvent = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/event/type/list',opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const saveTypeCateEvent = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/event/type/add',opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const getInfoTypeEvent  = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/event/type/edit/'+ opt.id).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const destroyTypeEvent  = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/event/type/delete/'+ opt.id).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const findTypeCateEvent = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/event/type/findtype/'+ opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};