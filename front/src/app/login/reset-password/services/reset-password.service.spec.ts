import { TestBed } from '@angular/core/testing';

import { ReserPasswordService } from './reser-password.service';

describe('ReserPasswordService', () => {
  let service: ReserPasswordService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(ReserPasswordService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
