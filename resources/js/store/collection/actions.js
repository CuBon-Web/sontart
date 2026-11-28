import {HTTP} from '../../core/plugins/http'

const wrap = (method, url, opt) => new Promise((resolve, reject) => {
    HTTP[method](url, opt).then(response => resolve(response.data)).catch(reject);
});

export const listCollections = ({commit}, opt) => wrap('post', '/api/collection/list', opt);
export const saveCollection = ({commit}, opt) => wrap('post', '/api/collection/create', opt);
export const detailCollection = ({commit}, opt) => wrap('get', '/api/collection/edit/' + opt.id);
export const deleteCollection = ({commit}, opt) => wrap('get', '/api/collection/delete/' + opt.id);
export const reorderCollections = ({commit}, opt) => wrap('post', '/api/collection/reorder', opt);
export const showCollectionPage = ({commit}, opt) => wrap('get', '/api/collection/page');
export const saveCollectionPage = ({commit}, opt) => wrap('post', '/api/collection/page', opt);
