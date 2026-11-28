import {HTTP} from '../../core/plugins/http'

const wrap = (method, url, opt) => new Promise((resolve, reject) => {
    HTTP[method](url, opt).then(response => resolve(response.data)).catch(reject);
});

export const listCourseCategories = ({commit}, opt) => wrap('post', '/api/course/category/list', opt);
export const saveCourseCategory = ({commit}, opt) => wrap('post', '/api/course/category/create', opt);
export const detailCourseCategory = ({commit}, opt) => wrap('get', '/api/course/category/edit/' + opt.id);
export const deleteCourseCategory = ({commit}, opt) => wrap('get', '/api/course/category/delete/' + opt.id);
export const reorderCourseCategories = ({commit}, opt) => wrap('post', '/api/course/category/reorder', opt);
export const listCourses = ({commit}, opt) => wrap('post', '/api/course/list', opt);
export const saveCourse = ({commit}, opt) => wrap('post', '/api/course/create', opt);
export const detailCourse = ({commit}, opt) => wrap('get', '/api/course/edit/' + opt.id);
export const deleteCourse = ({commit}, opt) => wrap('get', '/api/course/delete/' + opt.id);
export const reorderCourses = ({commit}, opt) => wrap('post', '/api/course/reorder', opt);
export const directUploadCourseVideo = ({commit}, opt) => wrap('post', '/api/course/video/direct-upload', opt);
export const statusCourseVideo = ({commit}, opt) => wrap('get', '/api/course/video/' + opt.uid);
export const deleteCourseVideo = ({commit}, opt) => wrap('get', '/api/course/video/delete/' + opt.uid);
export const listCourseOrders = ({commit}, opt) => wrap('post', '/api/course/order/list', opt);
export const listCourseStudents = ({commit}, opt) => wrap('post', '/api/course/order/students', opt);
export const searchCourseCustomers = ({commit}, opt) => wrap('post', '/api/course/order/customers', opt);
export const grantCourse = ({commit}, opt) => wrap('post', '/api/course/order/grant', opt);
export const confirmCourseOrder = ({commit}, opt) => wrap('post', '/api/course/order/confirm', opt);
export const cancelCourseOrder = ({commit}, opt) => wrap('post', '/api/course/order/cancel', opt);
export const setCourseOrderAccess = ({commit}, opt) => wrap('post', '/api/course/order/access', opt);
