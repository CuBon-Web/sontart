import {HTTP} from '../../core/plugins/http'

const wrap = (method, url, opt) => new Promise((resolve, reject) => {
    HTTP[method](url, opt).then(response => resolve(response.data)).catch(reject);
});

export const listArtists = ({commit}, opt) => wrap('post', '/api/art-data/list', opt);
export const saveArtist = ({commit}, opt) => wrap('post', '/api/art-data/create', opt);
export const detailArtist = ({commit}, opt) => wrap('get', '/api/art-data/edit/' + opt.id);
export const deleteArtist = ({commit}, opt) => wrap('get', '/api/art-data/delete/' + opt.id);

export const listArtistCategory = ({commit}, opt) => wrap('post', '/api/art-data/category/list', opt);
export const saveArtistCategory = ({commit}, opt) => wrap('post', '/api/art-data/category/add', opt);
export const detailArtistCategory = ({commit}, opt) => wrap('get', '/api/art-data/category/edit/' + opt.id);
export const deleteArtistCategory = ({commit}, opt) => wrap('get', '/api/art-data/category/delete/' + opt.id);

export const listArtistType = ({commit}, opt) => wrap('post', '/api/art-data/type/list', opt);
export const saveArtistType = ({commit}, opt) => wrap('post', '/api/art-data/type/add', opt);
export const detailArtistType = ({commit}, opt) => wrap('get', '/api/art-data/type/edit/' + opt.id);
export const deleteArtistType = ({commit}, opt) => wrap('get', '/api/art-data/type/delete/' + opt.id);
export const findArtistType = ({commit}, opt) => wrap('get', '/api/art-data/type/find/' + opt);

export const listArtDocuments = ({commit}, opt) => wrap('post', '/api/art-data/document/list', opt);
export const saveArtDocument = ({commit}, opt) => wrap('post', '/api/art-data/document/save', opt);
export const detailArtDocument = ({commit}, opt) => wrap('get', '/api/art-data/document/edit/' + opt.id);
export const deleteArtDocument = ({commit}, opt) => wrap('get', '/api/art-data/document/delete/' + opt.id);
export const uploadArtDocument = ({commit}, opt) => wrap('post', '/api/art-data/document/upload', opt);
export const listArtDocumentCategory = ({commit}, opt) => wrap('post', '/api/art-data/document/category/list', opt);
export const saveArtDocumentCategory = ({commit}, opt) => wrap('post', '/api/art-data/document/category/save', opt);
export const deleteArtDocumentCategory = ({commit}, opt) => wrap('get', '/api/art-data/document/category/delete/' + opt.id);

export const listArtistPosts = ({commit}, opt) => wrap('post', '/api/art-data/post/list', opt);
export const saveArtistPost = ({commit}, opt) => wrap('post', '/api/art-data/post/save', opt);
export const detailArtistPost = ({commit}, opt) => wrap('get', '/api/art-data/post/edit/' + opt.id);
export const deleteArtistPost = ({commit}, opt) => wrap('get', '/api/art-data/post/delete/' + opt.id);
