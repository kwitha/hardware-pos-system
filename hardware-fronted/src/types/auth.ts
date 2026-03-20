export interface User {
    id:number
    name:string
    email:string
    role: 'admin' | 'cashier'
}

export interface LoginPayload {
    email: string
    password: string
}
 export interface RegisterPayload {
    name: string
    email: string
    password: string
    password_confirmation: string
 }

 export interface ApiError {
    message: string
    errors?: Record<string, string[]>
 }