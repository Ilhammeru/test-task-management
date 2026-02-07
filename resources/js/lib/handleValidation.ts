export const handleValidation = (errorResponse: any) => {
    const errors: Record<string, string> = {};

    if (errorResponse?.status === 422 && errorResponse?.data?.errors) {
        const validationErrors = errorResponse.data.errors;
        Object.keys(validationErrors).forEach((field) => {
            errors[field] = validationErrors[field].join(', ');
        });
    }

    return errors;
};