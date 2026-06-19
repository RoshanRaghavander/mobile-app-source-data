const orderStatusEnum = Object.freeze({
    PENDING: 1,
    ACCEPT: 4,
    OUT_FOR_DELIVERY: 7,
    DELIVERED: 10,
    CANCELED: 13,
    REJECTED: 16,
    RETURNED: 19,
});
export default orderStatusEnum;
