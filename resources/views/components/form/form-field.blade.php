 @props(['label','name', 'type' => 'text' , 'dbName'=> null, 'formName' => null])                       
                        
                        <div class="mb-3">

                                <label for="{{ $label }}"
                                       class="form-label fw-semibold">
                                    {{ $label }}
                                </label>

                                <input type="{{ $type }}"
                                       name="{{ $name }}"
                                       id="{{ $label }}"
                                       class="form-control form-control-lg  @error($name,$formName) is-invalid @enderror"
                                       placeholder="Enter your {{ strtolower($label) }}"
                                       value="{{ old($name, $dbName) }}"
                                       
                                       {{$attributes}} >

                                @error($name,$formName)
                                    <div class="text-danger small mt-1 invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>