import {HTTP} from '../../core/plugins/http'


export const listTypeThree = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/product/type_three/list',opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};

export const destroyTypeThree  = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/product/type_three/delete/'+ opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};

export const getInfoTypeThree  = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/product/type_three/edit/'+ opt.id).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};

export const saveTypeThree = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/product/type_three/add',opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const findTypeCateThree = ({commit},opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/product/type_three/findCateType/'+ opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
